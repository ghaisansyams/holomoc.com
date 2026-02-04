<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Drivers\Gd\Driver;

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
                'email' => [
                    'required',
                    'email',
                    Rule::unique('users', 'email')
                        ->where(fn ($q) => $q->where('status', 1))
                        ->ignore($user->id),
                ],
                'phone_number' => 'required|string|min:10|max:15',
                'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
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
                'profile_image.image' => 'File must be an image',
                'profile_image.mimes' => 'Image must be: jpeg, png, jpg, gif, or webp',
                'profile_image.max' => 'Image size must not exceed 2MB',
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
                $data['password'] = Hash::make($request->new_password);
            }

            if ($request->hasFile('profile_image')) {
                if ($user->profile_image && Storage::disk('public')->exists($user->profile_image)) {
                    Storage::disk('public')->delete($user->profile_image);
                }

                $imagePath = $this->storeProfileImage($request->file('profile_image'));
                $data['profile_image'] = $imagePath;
            }

            $user->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully',
                'profile_image_url' => $user->profile_image ? asset('storage/' . $user->profile_image) : null
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function storeProfileImage($image)
    {
        $folder = 'profile-images';
        $imageName = '';

        do {
            $imageName = Str::random(16) . '.webp';
            $imagePath = $folder . '/' . $imageName;
        } while (User::where('profile_image', $imagePath)->exists());

        $manager = new ImageManager(new Driver());

        $originalSizeKB = $image->getSize() / 1024;
        $maxSizeKB = 200;

        if ($originalSizeKB <= $maxSizeKB) {
            $img = $manager->read($image->getRealPath());
            $encoded = $img->toWebp(90);

            Storage::disk('public')->put($imagePath, $encoded);
        } else {
            $img = $manager->read($image->getRealPath());

            $img->scale(500, 500);

            $quality = 85;
            $encoded = null;

            do {
                $encoded = $img->toWebp($quality);
                $currentSizeKB = strlen($encoded) / 1024;

                if ($currentSizeKB > $maxSizeKB) {
                    $quality -= 5;
                }

                if ($quality < 50) {
                    break;
                }
            } while ($currentSizeKB > $maxSizeKB && $quality >= 50);

            Storage::disk('public')->put($imagePath, $encoded);
        }

        return $imagePath;
    }
}
