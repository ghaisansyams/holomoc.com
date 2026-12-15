<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Mail\RegisterMail;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Mail\ResetPasswordMail;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerificationSuccessMail;
use Illuminate\Support\Facades\Storage;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function register()
    {
        return view('register');
    }

    public function postRegister(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => [
                    'required',
                    'email',
                    Rule::unique('users', 'email')
                        ->where(fn ($q) => $q->where('status', 1)),
                ],
                'phone_number' => 'required|string|min:10|max:15',
                'password' => [
                    'required',
                    'min:8',
                    'regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/',
                    'confirmed',
                ],
            ], [
                'password.regex' => 'Password must contain at least 1 uppercase letter, 1 number, and 1 symbol.',
            ]);

            $user = User::create([
                'name' => $request['name'],
                'email' => $request['email'],
                'phone_number' => $request['phone_number'],
                'password' => Hash::make($request->password),
                'email_verification_token' => Str::random(64),
            ]);

            $url = route('verify', ['token' => $user->email_verification_token]);

            Mail::to($user->email)->send(new RegisterMail($user, $url));

            return redirect()->route('login')
                ->with('success', 'Registration successful! A confirmation email has been sent to ' . $user->email . '. Please check your inbox (and also your spam folder).');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }
    
    public function verify(Request $request)
    {
        $token = $request->query('token');

        if (!$token) {
            return redirect()->route('login')
                ->with('error', 'Invalid or expired verification link.');
        }

        $user = User::where('email_verification_token', $token)->first();

        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Invalid or expired verification link.');
        }

        if ($user->email_verified_at) {
            return redirect()->route('login')
                ->with('success', 'Email already verified. Please login.');
        }

        $user->update([
            'email_verified_at' => Carbon::now(),
            'email_verification_token' => null,
        ]);

        Mail::to($user->email)->send(
            new VerificationSuccessMail($user)
        );

        return redirect()->route('login')
            ->with('success', 'Your email has been verified successfully. Please log in to continue.');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        if (request()->filled('error')) {
            return redirect()->route('login')
                ->with('error', 'Google sign in was cancelled. You can try again, or use your email and password.');
        }

        if (!request()->filled('code')) {
            return redirect()->route('login')
                ->with('error', 'Google sign in did not finish. Please try again.');
        }

        try {
            $googleUser = Socialite::driver('google')->stateless()->user();

            $user = User::where('email', $googleUser->email)->first();

            $avatarUrl = $googleUser->avatar;

            if ($user) {

                if (!$user->google_id) {
                    $user->google_id = $googleUser->id;
                }

                if (!$user->profile_image && $avatarUrl) {
                    $user->profile_image = $this->storeGoogleAvatar($avatarUrl);
                }

                $user->save();

            } else {

                $user = User::create([
                    'google_id' => $googleUser->id,
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'phone_number' => null,
                    'profile_image' => $avatarUrl ? $this->storeGoogleAvatar($avatarUrl) : null,
                    'password' => null,
                    'status' => 1,
                    'role' => 1,
                    'email_verified_at' => now(),
                    'email_verification_token' => null,
                ]);
            }

            if ($user->status != 1) {
                return redirect()->route('login')->with('error', 'Account inactive.');
            }

            if ($user->role != 1) {
                return redirect()->route('login')->with('error', 'Access denied.');
            }

            Auth::login($user);
            request()->session()->regenerate();

            return redirect()->route('index')
                ->with('success', 'Logged in with Google successfully.');

        } catch (\Exception $e) {
            report($e);

            return redirect()->route('login')
                ->with('error', 'We could not sign you in with Google. Please try again, or use your email and password.');
        }
    }

    private function storeGoogleAvatar(string $avatarUrl): string
    {
        $folder = 'profile-images';

        do {
            $imageName = Str::random(16) . '.jpg';
            $imagePath = $folder . '/' . $imageName;
        } while (User::where('profile_image', $imagePath)->exists());

        $imageContents = file_get_contents($avatarUrl);

        Storage::disk('public')->put($imagePath, $imageContents);

        return $imagePath;
    }

    public function login()
    {
        return view('login');
    }

    public function postLogin(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => [
                    'required',
                    'min:8',
                    'regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/',
                ],
            ], [
                'password.regex' => 'Password must contain at least 1 uppercase letter, 1 number, and 1 symbol.',
            ]);

            $user = User::where('email', $request->email)
                ->where('status', 1)
                ->first();

            if (!$user) {
                return back()->with('error', 'Invalid email or password.');
            }

            if (!Hash::check($request->password, $user->password)) {
                return back()->with('error', 'Invalid email or password.');
            }

            if (!$user->email_verified_at) {
                return back()->with('error', 'Please verify your email before logging in.');
            }

            if ($user->role != 1) {
                return back()->with('error', 'Access denied.');
            }

            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->route('index')
                ->with('success', 'You have successfully logged in.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }

    public function logout()
    {
        try {
            Auth::guard('web')->logout();
            session()->invalidate();
            session()->regenerateToken();

            return redirect()->route('login')
                ->with('success', 'You have been signed out.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }

    public function forgotPassword()
    {
        return view('forgot-password');
    }

    public function postForgotPassword(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email|exists:users,email',
            ]);

            $user = User::where('email', $request->email)->first();

            $token = Str::random(64);

            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $user->email],
                [
                    'token' => $token,
                    'created_at' => now(),
                ]
            );

            $url = route('reset-password', ['token' => $token]);

            Mail::to($user->email)->send(
                new ResetPasswordMail($user, $url)
            );

            return redirect()->route('login')
                ->with('success', 'A password reset link has been sent to ' . $user->email . '. Please check your inbox (and spam folder).');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }
    
    public function resetPassword(Request $request)
    {
        $token = $request->query('token');

        $reset = DB::table('password_reset_tokens')
            ->where('token', $token)
            ->first();

        if (!$reset) {
            return redirect()->route('login')
                ->with('error', 'Invalid or expired password reset link.');
        }

        return view('reset-password', [
            'token' => $reset->token,
            'email' => $reset->email,
        ]);
    }

    public function postResetPassword(Request $request)
    {
        try {
            $request->validate([
                'token' => 'required',
                'email' => 'required|email|exists:users,email',
                'password' => [
                    'required',
                    'min:8',
                    'regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/',
                    'confirmed',
                ],
            ], [
                'password.regex' => 'Password must contain at least 1 uppercase letter, 1 number, and 1 symbol.',
            ]);

            $reset = DB::table('password_reset_tokens')
                ->where('token', $request->token)
                ->where('email', $request->email)
                ->first();

            if (!$reset) {
                return back()->withErrors([
                    'token' => 'Invalid or expired password reset token.',
                ]);
            }

            $user = User::where('email', $reset->email)->first();

            if (!$user) {
                return back()->withErrors([
                    'email' => 'User not found.',
                ]);
            }

            $user->update([
                'password' => Hash::make($request->password),
            ]);

            DB::table('password_reset_tokens')
                ->where('email', $user->email)
                ->delete();

            return redirect()->route('login')
                ->with('success', 'Your password has been reset successfully. Please log in.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }
}
