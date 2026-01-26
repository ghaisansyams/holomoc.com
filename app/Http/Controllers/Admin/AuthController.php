<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        return view('admin.login');
    }

    public function postLogin(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email|exists:users,email',
                'password' => [
                    'required',
                    'min:8',
                    'regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/',
                ],
            ], [
                'password.regex' => 'Password must contain at least 1 uppercase letter, 1 number, and 1 symbol.',
            ]);

            if (!Auth::attempt($request->only('email', 'password'))) {
                return redirect()->route('admin.login')
                    ->with('error', 'Authentication failed. Please double-check your admin credentials.');
            }

            $user = Auth::user();

            if ($user->status != 1) {
                Auth::logout();

                return redirect()->route('admin.login')
                    ->with('error', 'Your admin account is currently disabled. Please contact the system administrator.');
            }

            if ($user->role != 0) {
                Auth::logout();

                return redirect()->route('admin.login')
                    ->with('error', 'Access denied. This account does not have administrator privileges.');
            }

            $request->session()->regenerate();

            return redirect()->route('admin.dashboard')
                ->with('success', 'You have successfully logged in.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()
                ->withErrors($e->errors())
                ->withInput();
        }
    }

    public function logout()
    {
        try {
            Auth::guard('web')->logout();
            session()->invalidate();
            session()->regenerateToken();

            return redirect()->route('admin.login')
                ->with('error', 'You have been signed out.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }
}
