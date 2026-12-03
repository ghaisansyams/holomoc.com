<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Rules\NotReservedSlug;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request) {
        if ($request->ajax()) {
            $data = Product::with('category.section', 'category', 'images')->where('status', 1)->orderBy('created_at', 'DESC');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('section', function ($row) {
                    return $row->category && $row->category->section ? $row->category->section->name : '-';
                })
                ->addColumn('category', function ($row) {
                    return $row->category ? $row->category->name : '-';
                })
                ->addColumn('thumbnail', function ($row) {
                    $image = $row->images->first();

                    if ($image) {
                        return '<img src="' . Storage::url($image->image) . '" 
                                alt="" 
                                width="100" 
                                height="70"
                                style="object-fit: cover;">';
                    }

                    return '-';
                })
                ->addColumn('summary', function ($row) {
                    return Str::limit(strip_tags($row->summary), 50, '...');
                })
                ->addColumn('visibility', function ($row) {
                    $badge = $row->publish_status === 'published' ? '<span class="badge bg-success">Published</span>' : '<span class="badge bg-secondary">Draft</span>';
                    if ($row->hasUnpublishedChanges()) $badge .= ' <span class="badge bg-warning text-dark">Unpublished changes</span>';
                    return $badge;
                })
                ->addColumn('action', function ($row) {
                    $html = '<div class="" style="display: flex; flex-wrap: nowrap; gap: 3px; !important">';
                    $html .= '<a class="btn btn-success" href="' . route('admin.product.microsite', $row->id) . '">Microsite</a>';
                    $html .= '<button type="button" class="btn btn-primary edit" data-id="' . $row->id . '">Edit</button>';
                    $html .= '<button type="button" class="btn btn-danger delete" data-id="' . $row->id . '" data-name="' . $row->name . '">Delete</button>';
                    $html .= '</div>';

                    return $html;
                })
                ->rawColumns(['thumbnail', 'summary', 'visibility', 'action'])
                ->make(true);
        }

        $categories = Category::where('status', 1)->get();

        return view('admin.product', compact('categories'));
    }

    public function create() {}

    public function store(Request $request) {
        try {
            $validator = Validator::make($request->all(), [
                'category_id' => 'required|exists:categories,id',
                'name' => ['required', 'string', 'max:255', new NotReservedSlug()],
                'description' => 'required|string',
                'summary' => 'required|string|max:255',
                'images' => 'required|array|min:1',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048'
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $product = Product::create([
                'category_id' => $request['category_id'],
                'name' => $request['name'],
                'slug' => $this->generateUniqueSlug(Product::class, $request->name),
                'description' => $request['description'],
                'summary' => $request['summary'],
                'publish_status' => 'draft',
            ]);

            if ($request->hasFile('images')) {
                $this->uploadProductImages($request->file('images'), $product->id);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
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

            $validator = Validator::make($request->all(), [
                'category_id' => 'required|exists:categories,id',
                'name' => ['required', 'string', 'max:255', new NotReservedSlug()],
                'description' => 'required|string',
                'summary' => 'required|string|max:255',
                'images' => 'nullable|array',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
                'deleted_images' => 'nullable|array',
                'deleted_images.*' => 'integer|exists:product_images,id'
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $currentImagesCount = $product->images()->count();
            $deletedImagesCount = $request->has('deleted_images') ? count($request->deleted_images) : 0;
            $newImagesCount = $request->hasFile('images') ? count($request->file('images')) : 0;
            
            $finalImagesCount = $currentImagesCount - $deletedImagesCount + $newImagesCount;
            
            if ($finalImagesCount < 1) {
                return response()->json([
                    'errors' => ['images' => ['Product must have at least one image.']]
                ], 422);
            }

            $product->update([
                'category_id' => $request['category_id'],
                'name' => $request['name'],
                'description' => $request['description'],
                'summary' => $request['summary'],
            ]);

            if ($request->has('deleted_images') && !empty($request->deleted_images)) {
                $this->deleteProductImages($request->deleted_images);
            }

            if ($request->hasFile('images')) {
                $this->uploadProductImages($request->file('images'), $product->id);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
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
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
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
            $imageName = Str::random(16) . '.' . $image->getClientOriginalExtension();
            $imagePath = $folder . '/' . $imageName;
        } while (ProductImage::where('image', $imagePath)->exists());

        Storage::disk('public')->put($imagePath, file_get_contents($image));

        return [
            'imagePath' => $imagePath,
        ];
    }

    private function deleteProductImages($imageIds)
    {
        $productImages = ProductImage::whereIn('id', $imageIds)->get();

        foreach ($productImages as $productImage) {
            if (Storage::disk('public')->exists($productImage->image)) {
                Storage::disk('public')->delete($productImage->image);
            }

            $productImage->delete();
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