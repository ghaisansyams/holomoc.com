<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Section;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

class SectionController extends Controller
{
    public function index(Request $request) {
        if ($request->ajax()) {
            $data = Section::where('status', 1)->orderBy('created_at', 'DESC');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('icon', function ($row) {
                    return '<i class="' . $row->icon . '"></i>';
                })
                ->addColumn('action', function ($row) {
                    $html = '<div class="" style="display: flex; flex-wrap: nowrap; gap: 3px; !important">';
                    $html .= '<button type="button" class="btn btn-primary edit" data-id="' . $row->id . '">Edit</button>';
                    $html .= '<button type="button" class="btn btn-danger delete" data-id="' . $row->id . '" data-name="' . $row->name . '">Delete</button>';
                    $html .= '</div>';

                    return $html;
                })
                ->rawColumns(['icon', 'action'])
                ->make(true);
        }

        return view('admin.section', [
            'icons' => config('bootstrap-icons'),
        ]);
    }

    public function create() {}

    public function store(Request $request) {
        try {
            $request->validate([
                'name' => 'required',
                'icon' => 'required',
            ]);

            $data = [
                'name' => $request['name'],
                'icon' => $request['icon'],
                'slug' => $this->generateUniqueSlug(Section::class, $request->name),
            ];

            Section::create($data);

            return response()->json(['success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    public function show($id) {
        $section = Section::find($id);

        if (!$section) {
            return response()->json(['error' => 'Section not found.'], 404);
        }

        return response()->json($section);
    }

    public function edit($id) {}

    public function update(Request $request, $id) {
        try {
            $section = Section::find($id);

            if (!$section) {
                return response()->json(['error' => 'Section not found.'], 404);
            }

            $request->validate([
                'name' => 'required',
                'icon' => 'required',
            ]);

            $data = [
                'name' => $request['name'],
                'icon' => $request['icon'],
                'slug' => $this->generateUniqueSlug(
                    Section::class,
                    $request->name,
                    $section->id
                ),
            ];

            $section->update($data);

            return response()->json(['success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    public function destroy($id) {
        try {
            $section = Section::find($id);

            if (!$section) {
                return response()->json(['success' => false, 'message' => 'Section not found.'], 404);
            }

            $section->update([
                'status' => 0,
            ]);

            return response()->json(['success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    private function generateUniqueSlug($model, $name, $id = null)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $count = 1;

        while (
            $model::where('slug', $slug)
                ->when($id, function ($query) use ($id) {
                    $query->where('id', '!=', $id);
                })
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }
}
