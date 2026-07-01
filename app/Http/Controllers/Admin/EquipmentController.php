<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\EquipmentImage;
use App\Rules\NotReservedSlug;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class EquipmentController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Equipment::with('images')->where('status', 1)->orderBy('created_at', 'DESC');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('thumbnail', function ($row) {
                    $image = $row->images->first();
                    if ($image) {
                        return '<img src="' . Storage::url($image->image) . '" alt="" width="100" height="70" style="object-fit: cover;">';
                    }
                    return '-';
                })
                ->addColumn('summary', function ($row) {
                    return Str::limit(strip_tags($row->summary), 50, '...');
                })
                ->addColumn('price', function ($row) {
                    return '<span class="badge bg-success">Rp ' .
                        number_format((float) $row->price, 0, ',', '.') .
                    '</span>';
                })
                ->addColumn('action', function ($row) {
                    $html = '<div style="display: flex; flex-wrap: nowrap; gap: 3px;">';
                    $html .= '<button type="button" class="btn btn-primary edit" data-id="' . $row->id . '">Edit</button>';
                    $html .= '<button type="button" class="btn btn-danger delete" data-id="' . $row->id . '" data-name="' . $row->name . '">Delete</button>';
                    $html .= '</div>';
                    return $html;
                })
                ->rawColumns(['thumbnail', 'price', 'summary', 'action'])
                ->make(true);
        }

        return view('admin.equipment');
    }

    public function create() {}

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => ['required', 'string', 'max:255', new NotReservedSlug()],
                'description' => 'required|string',
                'summary' => 'required|string|max:255',
                'price' => 'required|string|max:255',
                'images' => 'required|array|min:1',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $equipment = Equipment::create([
                'name' => $request->name,
                'slug' => $this->generateUniqueSlug(Equipment::class, $request->name),
                'description' => $request->description,
                'summary' => $request->summary,
                'price' => $request->price,
            ]);

            if ($request->hasFile('images')) {
                $this->uploadEquipmentImages($request->file('images'), $equipment->id);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        $equipment = Equipment::with('images')->find($id);

        if (!$equipment) {
            return response()->json(['error' => 'Equipment not found.'], 404);
        }

        $equipment->images_data = $equipment->images->map(function ($image) {
            return [
                'id' => $image->id,
                'name' => basename($image->image),
                'url' => Storage::url($image->image),
                'size' => Storage::exists('public/' . $image->image)
                    ? Storage::size('public/' . $image->image)
                    : 0,
            ];
        });

        return response()->json($equipment);
    }

    public function edit($id) {}

    public function update(Request $request, $id)
    {
        try {
            $equipment = Equipment::find($id);

            if (!$equipment) {
                return response()->json(['error' => 'Equipment not found.'], 404);
            }

            $validator = Validator::make($request->all(), [
                'name' => ['required', 'string', 'max:255', new NotReservedSlug()],
                'description' => 'required|string',
                'summary' => 'required|string|max:255',
                'price' => 'required|string|max:255',
                'images' => 'nullable|array',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
                'deleted_images' => 'nullable|array',
                'deleted_images.*' => 'integer|exists:equipment_images,id',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $currentImagesCount = $equipment->images()->count();
            $deletedImagesCount = $request->has('deleted_images') ? count($request->deleted_images) : 0;
            $newImagesCount = $request->hasFile('images') ? count($request->file('images')) : 0;
            $finalImagesCount = $currentImagesCount - $deletedImagesCount + $newImagesCount;

            if ($finalImagesCount < 1) {
                return response()->json([
                    'errors' => ['images' => ['Equipment must have at least one image.']],
                ], 422);
            }

            $equipment->update([
                'name' => $request->name,
                'slug' => $this->generateUniqueSlug(Equipment::class, $request->name, $equipment->id),
                'description' => $request->description,
                'summary' => $request->summary,
                'price' => $request->price,
            ]);

            if ($request->has('deleted_images') && !empty($request->deleted_images)) {
                $this->deleteEquipmentImages($request->deleted_images);
            }

            if ($request->hasFile('images')) {
                $this->uploadEquipmentImages($request->file('images'), $equipment->id);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $equipment = Equipment::find($id);

            if (!$equipment) {
                return response()->json(['success' => false, 'message' => 'Equipment not found.'], 404);
            }

            $equipment->update(['status' => 0]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    private function uploadEquipmentImages($images, $equipmentId)
    {
        foreach ($images as $image) {
            $imageData = $this->storeImage($image);
            EquipmentImage::create([
                'equipment_id' => $equipmentId,
                'image' => $imageData['imagePath'],
            ]);
        }
    }

    private function storeImage($image)
    {
        $folder = 'equipments';

        do {
            $imageName = Str::random(16) . '.' . $image->getClientOriginalExtension();
            $imagePath = $folder . '/' . $imageName;
        } while (EquipmentImage::where('image', $imagePath)->exists());

        Storage::disk('public')->put($imagePath, file_get_contents($image));

        return ['imagePath' => $imagePath];
    }

    private function deleteEquipmentImages($imageIds)
    {
        $equipmentImages = EquipmentImage::whereIn('id', $imageIds)->get();

        foreach ($equipmentImages as $equipmentImage) {
            if (Storage::disk('public')->exists($equipmentImage->image)) {
                Storage::disk('public')->delete($equipmentImage->image);
            }
            $equipmentImage->delete();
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