<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function profile()
    {
        $user = Auth::user();
        return view('profile', compact('user'));
    }

    public function profilePost(Request $request)
    {
        try {
            $user = Auth::user();

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $user->id,
                'phone_number' => 'required|string|min:10|max:15',
                'new_password' => [
                    'nullable',
                    'min:8',
                    'regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/',
                ],
                'new_password_confirmation' => [
                    'nullable',
                    'required_with:new_password',
                    'same:new_password'
                ],
            ], [
                'name.required' => 'Name is required',
                'email.required' => 'Email is required',
                'email.email' => 'Email must be valid',
                'email.unique' => 'Email already taken',
                'phone_number.required' => 'Phone number is required',
                'phone_number.min' => 'Phone number must be at least 10 characters',
                'phone_number.max' => 'Phone number must not exceed 15 characters',
                'new_password.min' => 'Password must be at least 8 characters',
                'new_password.regex' => 'Password must contain at least 1 uppercase letter, 1 number, and 1 symbol',
                'new_password_confirmation.required_with' => 'Please confirm your new password',
                'new_password_confirmation.same' => 'Password confirmation does not match',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $data = [
                'name' => $request->name,
                'email' => $request->email,
                'phone_number' => $request->phone_number,
            ];

            if ($request->filled('new_password')) {
                $data['password'] = bcrypt($request->new_password);
            }

            $user->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
