<?php

namespace App\Http\Controllers\Admin;

use App\Models\Game;
use App\Models\Format;
use App\Models\GameImage;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\DigitalProduct;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class DigitalProductController extends Controller
{
    public function index(Request $request) {
        if ($request->ajax()) {
            $data = DigitalProduct::with('format')->where('status', 1)->orderBy('created_at', 'DESC');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('thumbnail', function ($row) {
                    if ($row->image) {
                        return '<img src="' . Storage::url($row->image) . '" 
                                alt="' . $row->name . '" 
                                width="100" 
                                height="70"
                                style="object-fit: cover;">';
                    }

                    return '-';
                })
                ->addColumn('format', function ($row) {
                    return $row->format ? $row->format->extension : '-';
                })
                ->addColumn('action', function ($row) {
                    $html = '<div class="" style="display: flex; flex-wrap: nowrap; gap: 3px; !important">';
                    $html .= '<button type="button" class="btn btn-primary edit" data-id="' . $row->id . '">Edit</button>';
                    $html .= '<button type="button" class="btn btn-danger delete" data-id="' . $row->id . '" data-name="' . $row->name . '">Delete</button>';
                    $html .= '</div>';

                    return $html;
                })
                ->rawColumns(['thumbnail', 'action'])
                ->make(true);
        }

        $formats = Format::where('status', 1)->get();

        return view('admin.digital-product', compact('formats'));
    }

    public function create() {}

    public function store(Request $request) {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'summary' => 'required|string|max:255',
                'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
                'format_id' => 'required|integer|exists:formats,id',
                'download_url' => 'required|string',
                'url' => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $this->storeImage($request->file('image'));
            }

            $digitalProduct = DigitalProduct::create([
                'name' => $request['name'],
                'slug' => $this->generateUniqueSlug(DigitalProduct::class, $request->name),
                'description' => $request['description'],
                'summary' => $request['summary'],
                'image' => $imagePath,
                'format_id' => $request['format_id'],
                'download_url' => $request['download_url'],
                'url' => $request['url'],
            ]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show($id) {
        $digitalProduct = DigitalProduct::with('format')->find($id);

        if (!$digitalProduct) {
            return response()->json(['error' => 'Digital product not found.'], 404);
        }

        if ($digitalProduct->image) {
            $digitalProduct->image_data = [
                'name' => basename($digitalProduct->image),
                'url' => Storage::url($digitalProduct->image),
                'size' => Storage::exists('public/' . $digitalProduct->image) 
                    ? Storage::size('public/' . $digitalProduct->image) 
                    : 0
            ];
        }

        return response()->json($digitalProduct);
    }

    public function edit($id) {}

    public function update(Request $request, $id) {
        try {
            $digitalProduct = DigitalProduct::find($id);

            if (!$digitalProduct) {
                return response()->json(['error' => 'Digital product not found.'], 404);
            }

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'summary' => 'required|string|max:255',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'format_id' => 'required|integer|exists:formats,id',
                'download_url' => 'required|string',
                'url' => 'required|string',
                'delete_image' => 'nullable|boolean',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $imagePath = $digitalProduct->image;

            if ($request->has('delete_image') && $request->delete_image) {
                if ($digitalProduct->image && Storage::disk('public')->exists($digitalProduct->image)) {
                    Storage::disk('public')->delete($digitalProduct->image);
                }
                $imagePath = null;
            }

            if ($request->hasFile('image')) {
                if ($digitalProduct->image && Storage::disk('public')->exists($digitalProduct->image)) {
                    Storage::disk('public')->delete($digitalProduct->image);
                }
                $imagePath = $this->storeImage($request->file('image'));
            }

            $digitalProduct->update([
                'name' => $request['name'],
                'slug' => $this->generateUniqueSlug(DigitalProduct::class, $request->name, $digitalProduct->id),
                'description' => $request['description'],
                'summary' => $request['summary'],
                'image' => $imagePath,
                'format_id' => $request['format_id'],
                'download_url' => $request['download_url'],
                'url' => $request['url'],
            ]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id) {
        try {
            $digitalProduct = DigitalProduct::find($id);

            if (!$digitalProduct) {
                return response()->json(['success' => false, 'message' => 'Digital product not found.'], 404);
            }

            $digitalProduct->update([
                'status' => 0,
            ]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    private function storeImage($image)
    {
        $folder = 'products';
        $imageName = '';

        do {
            $imageName = Str::random(16) . '.' . $image->getClientOriginalExtension();
            $imagePath = $folder . '/' . $imageName;
        } while (DigitalProduct::where('image', $imagePath)->exists());

        Storage::disk('public')->put($imagePath, file_get_contents($image));

        return $imagePath;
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