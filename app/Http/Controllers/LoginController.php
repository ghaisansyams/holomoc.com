<?php

namespace App\Http\Controllers;

use App\Mail\ResetPasswordMail;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class LoginController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function postLogin(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email|exists:users,email',
                'password' => [
                    'required',
                    'min:8',
                    'regex:/^(?=.*[A-Z])(?=.*[0-9])(?=.*[\W_]).+$/',
                ], [
                    'password.regex' => 'Password must contain at least 1 uppercase letter, 1 number, and 1 symbol.',
                ],
            ]);
        
            $credentials = [
                'email' => $request->email,
                'password' => $request->password,
            ];
        
            if (Auth::guard('web')->attempt($credentials)) {
                $user = Auth::guard('web')->user();
        
                if ($user->status != 1) {
                    Auth::guard('web')->logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
        
                    return redirect()->route('login')
                        ->with('error', 'Your account is currently inactive. Please contact support.');
                }
        
                if ($user->role != 0) {
                    Auth::guard('web')->logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
        
                    return redirect()->route('login')
                        ->with('error', 'Access denied. You do not have permission to access this area.');
                }

                $request->session()->regenerate();

                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', 'Successfully signed in.');
            }

            return redirect()->route('login')
                ->with('error', 'Invalid credentials. Please try again.');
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
                ->with('error', 'You have been signed out.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }

    public function forgotPassword(Request $request)
    {
        return view('forgot-password');
    }

    public function postForgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request['email'])->first();

        if (!$user) {
            return back()->withErrors(['email' => 'User not found.']);
        }

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            ['token' => $token, 'created_at' => now()]
        );

        Mail::to($user->email)->send(
            new ResetPasswordMail($user, $token)
        );

        return redirect()->route('login')->with('success', 'Tautan untuk mereset password telah berhasil dikirim ke email Anda. Silakan periksa inbox atau folder spam Anda.');
    }
    
    public function resetPassword(Request $request)
    {
        $token = $request->query('token');

        $reset = DB::table('password_reset_tokens')->where('token', $token)->first();

        if (!$reset) {
            return abort(404, 'Invalid or expired token.');
        }

        return view('reset-password', [
            'token' => $reset->token,
            'email' => $reset->email,
        ]);
    }

    public function postResetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => [
                'required',
                'confirmed',
                'min:8',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*#?&]/'
            ],
        ]);

        $reset = DB::table('password_reset_tokens')->where('token', $request->token)->first();

        if (!$reset) {
            return back()->withErrors(['token' => 'Invalid or expired token.']);
        }

        $user = User::where('email', $reset->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'User not found.']);
        }

        $user->update([
            'password' => bcrypt($request->password),
        ]);

        DB::table('password_reset_tokens')->where('token', $request->token)->delete();

        return redirect()->route('login')->with('success', 'Your password has been successfully updated. Please sign in.');
    }

    public function forceLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            DB::table('sessions')->where('id', $request->session_id)->delete();

            DB::table('sessions')->where('id', Session::getId())->update([
                'user_id' => Auth::id(),
            ]);

            session()->regenerate();

            return response()->json([
                'status' => 'ok',
                'redirect' => $request->redirect ?? route('member.dashboard')
            ]);
        }

        return response()->json(['status' => 'fail'], 401);
    }
}
