<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request) {
        if ($request->ajax()) {
            $data = Product::with('category')->where('status', 1)->orderBy('created_at', 'DESC');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('category', function ($row) {
                    return $row->category ? $row->category->name : '-';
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

        $categories = Category::where('status', 1)->get();

        return view('admin.product', compact(
            'categories',
        ));
    }

    public function create() {}

    public function store(Request $request) {
        try {
            $request->validate([
                'category_id' => 'required|exists:categories,id',
                'slug' => $this->generateUniqueSlug(Product::class, $request->name),
                'name' => 'required',
                'description' => 'required',
                'images' => 'required|array|min:1',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            $data = [
                'category_id' => $request['category_id'],
                'name' => $request['name'],
                'slug' => $this->generateUniqueSlug(Product::class, $request->name),
                'description' => $request['description'],
            ];

            $product = Product::create($data);

            if ($request->hasFile('images')) {
                $this->uploadProductImages($request->file('images'), $product->id);
            }

            return response()->json(['success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    public function show($id) {
        $product = Product::with('images')->find($id);

        if (!$product) {
            return response()->json(['error' => 'Product not found.'], 404);
        }

        $product->images_data = $product->images->map(function($image) {
            return [
                'id' => $image->id,
                'name' => basename($image->image),
                'url' => Storage::url($image->image),
                'size' => Storage::exists('public/' . $image->image) 
                    ? Storage::size('public/' . $image->image) 
                    : 0
            ];
        });

        return response()->json($product);
    }

    public function edit($id) {}

    public function update(Request $request, $id) {
        try {
            $product = Product::find($id);

            if (!$product) {
                return response()->json(['error' => 'Product not found.'], 404);
            }

            $request->validate([
                'category_id' => 'required|exists:categories,id',
                'name' => 'required',
                'description' => 'required',
                'images' => 'nullable|array',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
                'deleted_images' => 'nullable|array',
                'deleted_images.*' => 'integer|exists:product_images,id'
            ]);

            $currentImagesCount = $product->images()->count();
            $deletedImagesCount = $request->has('deleted_images') ? count($request->deleted_images) : 0;
            $newImagesCount = $request->hasFile('images') ? count($request->file('images')) : 0;
            
            $finalImagesCount = $currentImagesCount - $deletedImagesCount + $newImagesCount;
            
            // Validasi minimal 1 gambar harus ada
            if ($finalImagesCount < 1) {
                return response()->json([
                    'errors' => ['images' => ['Product must have at least one image.']]
                ], 422);
            }

            $data = [
                'category_id' => $request['category_id'],
                'name' => $request['name'],
                'slug' => $this->generateUniqueSlug(
                    Product::class,
                    $request->name,
                    $product->id
                ),
                'description' => $request['description'],
            ];

            $product->update($data);

            if ($request->has('deleted_images') && !empty($request->deleted_images)) {
                $this->deleteProductImages($request->deleted_images);
            }

            if ($request->hasFile('images')) {
                $this->uploadProductImages($request->file('images'), $product->id);
            }

            return response()->json(['success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    public function destroy($id) {
        try {
            $product = Product::find($id);

            if (!$product) {
                return response()->json(['success' => false, 'message' => 'Product not found.'], 404);
            }

            $product->update([
                'status' => 0,
            ]);

            return response()->json(['success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    private function uploadProductImages($images, $productId)
    {
        foreach ($images as $image) {
            $imageData = $this->storeImage($image);

            ProductImage::create([
                'product_id' => $productId,
                'image' => $imageData['imagePath'],
            ]);
        }
    }

    private function storeImage($image)
    {
        $folder = 'products';
        $imageName = '';

        do {
            $imageName = \Illuminate\Support\Str::random(16) . '.' . $image->getClientOriginalExtension();

            $imagePath = $folder . '/' . $imageName;

        } while (ProductImage::where('image', $imagePath)->exists());

        Storage::disk('public')->put($imagePath, file_get_contents($image));

        return [
            'imagePath' => $imagePath,
        ];
    }

    private function deleteProductImages($imageIds)
    {
        $images = ProductImage::whereIn('id', $imageIds)->get();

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