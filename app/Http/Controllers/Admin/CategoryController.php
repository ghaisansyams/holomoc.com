<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Section;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request) {
        if ($request->ajax()) {
            $data = Category::with('section')->where('status', 1)->orderBy('created_at', 'DESC');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('section', function ($row) {
                    return $row->section ? $row->section->name : '-';
                })
                ->addColumn('action', function ($row) {
                    $html = '<div class="" style="display: flex; flex-wrap: nowrap; gap: 3px; !important">';
                    $html .= '<button type="button" class="btn btn-primary edit" data-id="' . $row->id . '">Edit</button>';
                    if ($row->status == 0) {
                        $html .= '<button type="button" class="btn btn-danger delete" data-id="' . $row->id . '" style="text-wrap: nowrap;">Delete Permanently</button>';
                    } else {
                        $html .= '<button type="button" class="btn btn-danger delete" data-id="' . $row->id . '">Delete</button>';
                    }
                    $html .= '</div>';

                    return $html;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $sections = Section::where('status', 1)->get();

        return view('admin.category', compact(
            'sections',
        ));
    }

    public function create() {}

    public function store(Request $request) {
        try {
            $request->validate([
                'section_id' => 'required|exists:sections,id',
                'name' => 'required',
            ]);

            $data = [
                'section_id' => $request['section_id'],
                'name' => $request['name'],
                'slug' => $this->generateUniqueSlug(Category::class, $request->name),
            ];

            Category::create($data);

            return response()->json(['success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    public function show($id) {
        $category = Category::find($id);

        if (!$category) {
            return response()->json(['error' => 'Category not found.'], 404);
        }

        return response()->json($category);
    }

    public function edit($id) {}

    public function update(Request $request, $id) {
        try {
            $category = Category::find($id);

            if (!$category) {
                return response()->json(['error' => 'Category not found.'], 404);
            }

            $request->validate([
                'section_id' => 'required|exists:sections,id',
                'name' => 'required',
            ]);

            $data = [
                'section_id' => $request['section_id'],
                'name' => $request['name'],
                'slug' => $this->generateUniqueSlug(
                    Category::class,
                    $request->name,
                    $category->id
                ),
            ];

            $category->update($data);

            return response()->json(['success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    public function destroy($id) {
        try {
            $category = Category::find($id);

            if (!$category) {
                return response()->json(['success' => false, 'message' => 'Category not found.'], 404);
            }

            $category->update([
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
