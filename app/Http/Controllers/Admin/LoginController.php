<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login() {
        return view('admin.login');
    }

    public function postLogin(Request $request) {
        try {
            $request->validate([
                'email' => 'required|email|exists:users,email',
                'password' => 'required',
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
        
                    return redirect()->route('admin.login')
                        ->with('error', 'Your account is currently inactive. Please contact support.');
                }
        
                if ($user->role != 0) {
                    Auth::guard('web')->logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
        
                    return redirect()->route('admin.login')
                        ->with('error', 'Access denied. You do not have permission to access this area.');
                }

                $request->session()->regenerate();

                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', 'Successfully signed in.');
            }

            return redirect()->route('admin.login')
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
                ->with('success', 'You have been signed out.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }
}
