<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\DigitalProduct;
use App\Models\DigitalProductImage;
use App\Models\Format;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class DigitalProductController extends Controller
{
    public function index(Request $request) {
        if ($request->ajax()) {
            $data = DigitalProduct::with(['digitalProductImages', 'format'])->where('status', 1)->orderBy('created_at', 'DESC');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('thumbnail', function ($row) {
                    $image = $row->digitalProductImages->first();

                    if ($image) {
                        return '<img src="' . Storage::url($image->image) . '" 
                                alt="' . $row->name . '" 
                                width="100" 
                                height="70"
                                style="object-fit: cover; border-radius: 4px;">';
                    }

                    return '<div style="width: 100px; height: 70px; background: #f0f0f0; display: flex; align-items: center; justify-content: center; border-radius: 4px;">
                                <i class="fas fa-image text-muted"></i>
                            </div>';
                })
                ->addColumn('format', function ($row) {
                    return $row->format ? '<span class="badge bg-info">' . $row->format->extension . '</span>' : '-';
                })
                ->addColumn('price', function ($row) {
                    return '<span class="badge bg-success">Rp ' . number_format($row->price, 0, ',', '.') . '</span>';
                })
                ->addColumn('action', function ($row) {
                    $html = '<div class="" style="display: flex; flex-wrap: nowrap; gap: 3px; !important">';
                    $html .= '<button type="button" class="btn btn-primary edit" data-id="' . $row->id . '">Edit</button>';
                    $html .= '<button type="button" class="btn btn-danger delete" data-id="' . $row->id . '" data-name="' . $row->name . '">Delete</button>';
                    $html .= '</div>';

                    return $html;
                })
                ->rawColumns(['thumbnail', 'format', 'price', 'action'])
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
                'price' => 'required|numeric|min:0',
                'format_id' => 'required|exists:formats,id',
                'images' => 'required|array|min:1',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'download_url' => 'required|string',
                'embed_url' => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $digitalProduct = DigitalProduct::create([
                'name' => $request->name,
                'slug' => $this->generateUniqueSlug(DigitalProduct::class, $request->name),
                'description' => $request->description,
                'summary' => $request->summary,
                'price' => $request->price,
                'format_id' => $request->format_id,
                'download_url' => $request->download_url,
                'embed_url' => $request->embed_url,
            ]);

            if ($request->hasFile('images')) {
                $this->uploadImages($request->file('images'), $digitalProduct->id);
            }

            return response()->json([
                'success' => true,
                'message' => 'Digital Product created successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show($id) {
        $digitalProduct = DigitalProduct::with(['digitalProductImages', 'format'])->find($id);

        if (!$digitalProduct) {
            return response()->json(['error' => 'Digital Product not found.'], 404);
        }

        $digitalProduct->images_data = $digitalProduct->digitalProductImages->map(function($image) {
            return [
                'id' => $image->id,
                'name' => basename($image->image),
                'url' => Storage::url($image->image),
                'size' => Storage::exists('public/' . $image->image) 
                    ? Storage::size('public/' . $image->image) 
                    : 0
            ];
        });

        return response()->json($digitalProduct);
    }

    public function edit($id) {}

    public function update(Request $request, $id) {
        try {
            $digitalProduct = DigitalProduct::find($id);

            if (!$digitalProduct) {
                return response()->json(['error' => 'Digital Product not found.'], 404);
            }

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'summary' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
                'format_id' => 'required|exists:formats,id',
                'images' => 'nullable|array',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'deleted_images' => 'nullable|array',
                'deleted_images.*' => 'integer|exists:digital_product_images,id',
                'download_url' => 'required|string',
                'embed_url' => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $currentImagesCount = $digitalProduct->digitalProductImages()->count();
            $deletedImagesCount = $request->has('deleted_images') ? count($request->deleted_images) : 0;
            $newImagesCount = $request->hasFile('images') ? count($request->file('images')) : 0;
            
            $finalImagesCount = $currentImagesCount - $deletedImagesCount + $newImagesCount;
            
            if ($finalImagesCount < 1) {
                return response()->json([
                    'errors' => ['images' => ['Digital Product must have at least one image.']]
                ], 422);
            }

            $digitalProduct->update([
                'name' => $request->name,
                'slug' => $this->generateUniqueSlug(DigitalProduct::class, $request->name, $digitalProduct->id),
                'description' => $request->description,
                'summary' => $request->summary,
                'price' => $request->price,
                'format_id' => $request->format_id,
                'download_url' => $request->download_url,
                'embed_url' => $request->embed_url ?? '',
            ]);

            if ($request->has('deleted_images') && !empty($request->deleted_images)) {
                $this->deleteImages($request->deleted_images);
            }

            if ($request->hasFile('images')) {
                $this->uploadImages($request->file('images'), $digitalProduct->id);
            }

            return response()->json([
                'success' => true,
                'message' => 'Digital Product updated successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id) {
        try {
            $digitalProduct = DigitalProduct::find($id);

            if (!$digitalProduct) {
                return response()->json(['success' => false, 'message' => 'Digital Product not found.'], 404);
            }

            $digitalProduct->update([
                'status' => 0,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Digital Product deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    private function uploadImages($images, $digitalProductId)
    {
        foreach ($images as $image) {
            $imageData = $this->storeImage($image);

            DigitalProductImage::create([
                'digital_product_id' => $digitalProductId,
                'image' => $imageData['imagePath'],
            ]);
        }
    }

    private function storeImage($image)
    {
        $folder = 'digital-products';
        $imageName = '';

        do {
            $imageName = Str::random(16) . '.' . $image->getClientOriginalExtension();
            $imagePath = $folder . '/' . $imageName;
        } while (DigitalProductImage::where('image', $imagePath)->exists());

        Storage::disk('public')->put($imagePath, file_get_contents($image));

        return [
            'imagePath' => $imagePath,
        ];
    }

    private function deleteImages($imageIds)
    {
        $images = DigitalProductImage::whereIn('id', $imageIds)->get();

        foreach ($images as $image) {
            if (Storage::disk('public')->exists($image->image)) {
                Storage::disk('public')->delete($image->image);
            }

            $image->delete();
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