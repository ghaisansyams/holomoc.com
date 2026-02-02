<?php

namespace App\Http\Controllers\Admin;

use App\Models\Service;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index(Request $request) {
        if ($request->ajax()) {
            $data = Service::where('status', 1)->orderBy('created_at', 'DESC');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('description', function ($row) {
                    return Str::limit(strip_tags($row->description), 50, '...');
                })
                ->addColumn('action', function ($row) {
                    $html = '<div class="" style="display: flex; flex-wrap: nowrap; gap: 3px; !important">';
                    $html .= '<button type="button" class="btn btn-primary edit" data-id="' . $row->id . '">Edit</button>';
                    $html .= '<button type="button" class="btn btn-danger delete" data-id="' . $row->id . '" data-name="' . $row->name . '">Delete</button>';
                    $html .= '</div>';

                    return $html;
                })
                ->rawColumns(['description', 'action'])
                ->make(true);
        }

        return view('admin.service');
    }

    public function create() {}

    public function store(Request $request) {
        try {
            $request->validate([
                'title' => 'required',
                'description' => 'required|string|max:255',
            ]);

            $data = [
                'title' => $request['title'],
                'description' => $request['description'],
            ];

            Service::create($data);

            return response()->json(['success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    public function show($id) {
        $service = Service::find($id);

        if (!$service) {
            return response()->json(['error' => 'Service not found.'], 404);
        }

        return response()->json($service);
    }

    public function edit($id) {}

    public function update(Request $request, $id) {
        try {
            $service = Service::find($id);

            if (!$service) {
                return response()->json(['error' => 'Service not found.'], 404);
            }

            $request->validate([
                'title' => 'required',
                'description' => 'required|string|max:255',
            ]);

            $data = [
                'title' => $request['title'],
                'description' => $request['description'],
            ];

            $service->update($data);

            return response()->json(['success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    public function destroy($id) {
        try {
            $service = Service::find($id);

            if (!$service) {
                return response()->json(['success' => false, 'message' => 'Service not found.'], 404);
            }

            $service->update([
                'status' => 0,
            ]);

            return response()->json(['success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }
}
