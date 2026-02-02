<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
                'email' => 'required|email',
                'phone_number' => 'required',
                'address' => 'required',
                'title' => 'required',
                'subtitle' => 'required',
                'background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
                'description' => 'required',
                'description_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
                'description_summary' => 'required',
                'brochure' => 'nullable|mimes:pdf|max:10240',
                'bank' => 'required',
                'account_name' => 'required',
                'account_number' => 'required',
            ]);

            $data = [
                'email' => $request->email,
                'phone_number' => $request->phone_number,
                'address' => $request->address,
                'title' => $request->title,
                'subtitle' => $request->subtitle,
                'description' => $request->description,
                'bank' => $request->bank,
                'account_name' => $request->account_name,
                'account_number' => $request->account_number,
            ];

            if ($request->hasFile('background_image')) {
                if ($setting->background_image && Storage::disk('public')->exists($setting->background_image)) {
                    Storage::disk('public')->delete($setting->background_image);
                }
                
                $backgroundImage = $request->file('background_image');
                $backgroundImageName = time() . '_background_' . $backgroundImage->getClientOriginalName();
                $backgroundImagePath = $backgroundImage->storeAs('settings', $backgroundImageName, 'public');
                $data['background_image'] = $backgroundImagePath;
            }

            if ($request->hasFile('description_image')) {
                if ($setting->description_image && Storage::disk('public')->exists($setting->description_image)) {
                    Storage::disk('public')->delete($setting->description_image);
                }
                
                $descriptionImage = $request->file('description_image');
                $descriptionImageName = time() . '_description_' . $descriptionImage->getClientOriginalName();
                $descriptionImagePath = $descriptionImage->storeAs('settings', $descriptionImageName, 'public');
                $data['description_image'] = $descriptionImagePath;
            }

            if ($request->hasFile('brochure')) {
                if ($setting->brochure && Storage::disk('public')->exists($setting->brochure)) {
                    Storage::disk('public')->delete($setting->brochure);
                }
                
                $brochure = $request->file('brochure');
                $brochureName = time() . '_brochure_' . $brochure->getClientOriginalName();
                $brochurePath = $brochure->storeAs('settings', $brochureName, 'public');
                $data['brochure'] = $brochurePath;
            }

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