<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SettingController extends Controller
{
    public function index(Request $request) {
        if ($request->ajax()) {
            $data = Setting::where('status', 1)->orderBy('created_at', 'DESC');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $html = '<div class="" style="display: flex; flex-wrap: nowrap; gap: 3px; !important">';
                    $html .= '<button type="button" class="btn btn-primary edit" data-id="' . $row->id . '">Edit</button>';
                    $html .= '</div>';

                    return $html;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.setting');
    }

    public function create() {}

    public function store(Request $request) {}

    public function show($id) {
        $setting = Setting::find($id);

        if (!$setting) {
            return response()->json(['error' => 'Setting not found.'], 404);
        }

        return response()->json($setting);
    }

    public function edit($id) {}

    public function update(Request $request, $id) {
        try {
            $setting = Setting::find($id);

            if (!$setting) {
                return response()->json(['error' => 'Setting not found.'], 404);
            }

            $request->validate([
                'email' => 'required',
                'phone' => 'required',
                'address' => 'required',
            ]);

            $data = [
                'email' => $request['email'],
                'phone' => $request['phone'],
                'address' => $request['address'],
            ];

            $setting->update($data);

            return response()->json(['success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    public function destroy($id) {
        try {
            $setting = Setting::find($id);

            if (!$setting) {
                return response()->json(['success' => false, 'message' => 'Setting not found.'], 404);
            }

            $setting->update([
                'status' => 0,
            ]);

            return response()->json(['success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }
}
