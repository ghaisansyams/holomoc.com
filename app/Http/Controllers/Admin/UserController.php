<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Intervention\Image\ImageManager;
use App\Mail\VerificationSuccessMail;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Drivers\Gd\Driver;

class UserController extends Controller
{
    public function index(Request $request) {
        if ($request->ajax()) {
            $data = User::where('role', 1)->where('status', 1)->orderBy('created_at', 'DESC');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('profile', function ($row) {
                    if ($row->profile_image) {
                        return '<img src="' . asset('storage/' . $row->profile_image) . '" alt="Profile" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">';
                    }
                    return '<div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto" style="width: 40px; height: 40px; font-size: 18px;">' . strtoupper(substr($row->name, 0, 1)) . '</div>';
                })
                ->addColumn('status_verification', function ($row) {
                    if ($row->email_verified_at) {
                        return '<span class="badge bg-success text-white">Verified</span>';
                    }

                    return '<span class="badge bg-danger text-white">Unverified</span>';
                })
                ->addColumn('action', function ($row) {
                    $html = '<div class="" style="display: flex; flex-wrap: nowrap; gap: 3px; !important">';
                    if (!$row->email_verified_at) {
                        $html .= '<button type="button" class="btn btn-warning verify" data-id="' . $row->id . '" data-name="' . $row->name . '">Verify</button>';
                    }
                    $html .= '<button type="button" class="btn btn-primary edit" data-id="' . $row->id . '">Edit</button>';
                    $html .= '<button type="button" class="btn btn-danger delete" data-id="' . $row->id . '" data-name="' . $row->name . '">Delete</button>';
                    $html .= '</div>';

                    return $html;
                })
                ->rawColumns(['profile', 'status_verification', 'action'])
                ->make(true);
        }

        return view('admin.user');
    }

    public function create() {}

    public function store(Request $request) {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => [
                    'required',
                    'email',
                    Rule::unique('users', 'email')->where(function ($query) {
                        return $query->where('status', 1);
                    }),
                ],
                'phone_number' => 'required|string|min:10|max:15',
                'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'password' => [
                    'required',
                    'min:8',
                    'regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/',
                    'confirmed',
                ],
            ], [
                'password.regex' => 'Password must contain at least 1 uppercase letter, 1 number, and 1 symbol.',
                'profile_image.image' => 'File must be an image',
                'profile_image.mimes' => 'Image must be: jpeg, png, jpg, gif, or webp',
                'profile_image.max' => 'Image size must not exceed 2MB',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $data = [
                'name' => $request['name'],
                'email' => $request['email'],
                'phone_number' => $request['phone_number'],
                'email_verified_at' => Carbon::now(),
                'password' => Hash::make($request->password),
                'role' => 1,
            ];

            if ($request->hasFile('profile_image')) {
                $imagePath = $this->storeProfileImage($request->file('profile_image'));
                $data['profile_image'] = $imagePath;
            }

            User::create($data);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show($id) {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['error' => 'User not found.'], 404);
        }

        return response()->json($user);
    }

    public function edit($id) {}

    public function update(Request $request, $id) {
        try {
            $user = User::find($id);

            if (!$user) {
                return response()->json(['error' => 'User not found.'], 404);
            }

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => [
                    'required',
                    'email',
                    Rule::unique('users', 'email')
                        ->where(fn ($q) => $q->where('status', 1))
                        ->ignore($id),
                ],
                'phone_number' => 'required|string|min:10|max:15',
                'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'password' => [
                    'nullable',
                    'min:8',
                    'regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/',
                    'confirmed',
                ],
            ], [
                'password.regex' => 'Password must contain at least 1 uppercase letter, 1 number, and 1 symbol.',
                'profile_image.image' => 'File must be an image',
                'profile_image.mimes' => 'Image must be: jpeg, png, jpg, gif, or webp',
                'profile_image.max' => 'Image size must not exceed 2MB',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $data = [
                'name' => $request['name'],
                'email' => $request['email'],
                'phone_number' => $request['phone_number'],
            ];

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            if ($request->hasFile('profile_image')) {
                if ($user->profile_image && Storage::disk('public')->exists($user->profile_image)) {
                    Storage::disk('public')->delete($user->profile_image);
                }

                $imagePath = $this->storeProfileImage($request->file('profile_image'));
                $data['profile_image'] = $imagePath;
            }

            $user->update($data);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id) {
        try {
            $user = User::find($id);

            if (!$user) {
                return response()->json(['success' => false, 'message' => 'User not found.'], 404);
            }

            $user->update([
                'status' => 0,
            ]);

            return response()->json(['success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    public function verify($id) {
        try {
            $user = User::find($id);

            if (!$user) {
                return response()->json(['success' => false, 'message' => 'User not found.'], 404);
            }

            if ($user->email_verified_at) {
                return response()->json(['success' => false, 'message' => 'User already verified.'], 400);
            }

            $user->update([
                'email_verified_at' => now(),
                'email_verification_token' => null,
            ]);

            Mail::to($user->email)->send(
                new VerificationSuccessMail($user)
            );

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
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