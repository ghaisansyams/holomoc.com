<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partnership;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;

class PartnershipController extends Controller
{
    public function index(Request $request) {
        if ($request->ajax()) {
            $data = Partnership::where('status', 1)->orderBy('created_at', 'DESC');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('logo', function ($row) {
                    $logoUrl = asset('storage/' . $row->logo);
                    return '<img src="' . $logoUrl . '" alt="' . $row->name . '" style="max-width: 80px; max-height: 60px; object-fit: contain;">';
                })
                ->addColumn('action', function ($row) {
                    $html = '<div class="" style="display: flex; flex-wrap: nowrap; gap: 3px; !important">';
                    $html .= '<button type="button" class="btn btn-primary edit" data-id="' . $row->id . '">Edit</button>';
                    $html .= '<button type="button" class="btn btn-danger delete" data-id="' . $row->id . '" data-name="' . $row->name . '">Delete</button>';
                    $html .= '</div>';

                    return $html;
                })
                ->rawColumns(['logo', 'action'])
                ->make(true);
        }

        return view('admin.partnership');
    }

    public function create() {}

    public function store(Request $request) {
        try {
            $request->validate([
                'name' => 'required',
                'logo' => 'required|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
            ]);

            $data = [
                'name' => $request->name,
                'link' => $request->link,
            ];

            if ($request->hasFile('logo')) {
                $logo = $request->file('logo');
                $logoPath = $logo->store('partnerships', 'public');
                $data['logo'] = $logoPath;
            }

            Partnership::create($data);

            return response()->json(['success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    public function show($id) {
        $partnership = Partnership::find($id);

        if (!$partnership) {
            return response()->json(['error' => 'Partnership not found.'], 404);
        }

        $partnership->logo_url = asset('storage/' . $partnership->logo);

        return response()->json($partnership);
    }

    public function edit($id) {}

    public function update(Request $request, $id) {
        try {
            $partnership = Partnership::find($id);

            if (!$partnership) {
                return response()->json(['error' => 'Partnership not found.'], 404);
            }

            $request->validate([
                'name' => 'required',
                'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
            ]);

            $data = [
                'name' => $request->name,
                'link' => $request->link,
            ];

            if ($request->hasFile('logo')) {
                if ($partnership->logo && Storage::disk('public')->exists($partnership->logo)) {
                    Storage::disk('public')->delete($partnership->logo);
                }

                $logo = $request->file('logo');
                $logoPath = $logo->store('partnerships', 'public');
                $data['logo'] = $logoPath;
            }

            $partnership->update($data);

            return response()->json(['success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    public function destroy($id) {
        try {
            $partnership = Partnership::find($id);

            if (!$partnership) {
                return response()->json(['success' => false, 'message' => 'Partnership not found.'], 404);
            }

            $partnership->update([
                'status' => 0,
            ]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}