<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerificationSuccessMail;

class UserController extends Controller
{
    public function index(Request $request) {
        if ($request->ajax()) {
            $data = User::where('role', 1)->where('status', 1)->orderBy('created_at', 'DESC');
            return DataTables::of($data)
                ->addIndexColumn()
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
                ->rawColumns(['status_verification', 'action'])
                ->make(true);
        }

        return view('admin.user');
    }

    public function create() {}

    public function store(Request $request) {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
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

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            User::create([
                'name' => $request['name'],
                'email' => $request['email'],
                'phone_number' => $request['phone_number'],
                'email_verified_at' => Carbon::now(),
                'password' => bcrypt($request['password']),
                'role' => 1,
                'status' => 1,
            ]);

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
                'email' => 'required|email|unique:users,email,' . $id,
                'phone_number' => 'required|string|min:10|max:15',
                'password' => [
                    'nullable',
                    'min:8',
                    'regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/',
                    'confirmed',
                ],
            ], [
                'password.regex' => 'Password must contain at least 1 uppercase letter, 1 number, and 1 symbol.',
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
                $data['password'] = bcrypt($request['password']);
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
}