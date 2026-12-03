<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Section;
use App\Rules\NotReservedSlug;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class SectionController extends Controller
{
    private const MAX_ICON_SIZE_KB = 50;

    public function orderList() {
        $sections = Section::where('status', 1)->orderBy('order', 'ASC')->get(['id', 'name', 'order']);
        return response()->json($sections);
    }

    public function reorder(Request $request) {
        try {
            $order = $request->input('order', []);
            foreach ($order as $index => $id) {
                Section::where('id', $id)->update(['order' => $index + 1]);
            }
            Cache::forget('nav_sections');
            Cache::forget('footer_sections');
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function index(Request $request) {
        if ($request->ajax()) {
            $data = Section::where('status', 1)->orderBy('order', 'ASC');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('icon', function ($row) {
                    if ($row->icon && Storage::disk('public')->exists($row->icon)) {
                        $src = Storage::url($row->icon);
                    } else {
                        $src = asset('img/question.png');
                    }

                    return '<img src="'.$src.'" alt="'.$row->name.'" width="50" height="50" style="object-fit: cover;">';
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

        return view('admin.section');
    }

    public function create() {}

    public function store(Request $request) {
        try {
            $validator = Validator::make($request->all(), [
                'name' => ['required', 'string', 'max:255', new NotReservedSlug()],
                'description' => 'nullable|string|max:1000',
                'icon' => 'required|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            if ($request->hasFile('icon')) {
                $image = $request->file('icon');
                list($width, $height) = getimagesize($image->getRealPath());

                if ($width != $height) {
                    return response()->json([
                        'errors' => ['icon' => ['Icon image must have a 1:1 aspect ratio (square image).']]
                    ], 422);
                }
            }

            $iconPath = $this->storeIcon($request->file('icon'));

            Section::create([
                'name' => $request->name,
                'icon' => $iconPath,
                'description' => $request->description ?: null,
                'slug' => $this->generateUniqueSlug(Section::class, $request->name),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Section created successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show($id) {
        $section = Section::find($id);

        if (!$section) {
            return response()->json(['error' => 'Section not found.'], 404);
        }

        $section->icon_url = $section->icon ? Storage::url($section->icon) : null;

        return response()->json($section);
    }

    public function edit($id) {}

    public function update(Request $request, $id) {
        try {
            $section = Section::find($id);

            if (!$section) {
                return response()->json(['error' => 'Section not found.'], 404);
            }

            $validator = Validator::make($request->all(), [
                'name' => ['required', 'string', 'max:255', new NotReservedSlug()],
                'description' => 'nullable|string|max:1000',
                'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            if ($request->hasFile('icon')) {
                $image = $request->file('icon');
                list($width, $height) = getimagesize($image->getRealPath());
                
                if ($width != $height) {
                    return response()->json([
                        'errors' => ['icon' => ['Icon image must have a 1:1 aspect ratio (square image).']]
                    ], 422);
                }
            }

            $section->update([
                'name' => $request->name,
                'description' => $request->description ?: null,
                'slug' => $this->generateUniqueSlug(
                    Section::class,
                    $request->name,
                    $section->id
                ),
            ]);

            if ($request->hasFile('icon')) {
                if ($section->icon && Storage::disk('public')->exists($section->icon)) {
                    Storage::disk('public')->delete($section->icon);
                }

                $iconPath = $this->storeIcon($request->file('icon'));
                $section->update(['icon' => $iconPath]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Section updated successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id) {
        try {
            $section = Section::find($id);

            if (!$section) {
                return response()->json(['success' => false, 'message' => 'Section not found.'], 404);
            }

            if ($section->icon && Storage::disk('public')->exists($section->icon)) {
                Storage::disk('public')->delete($section->icon);
            }

            $section->update([
                'status' => 0,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Section deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    private function storeIcon($icon)
    {
        $folder = 'sections';
        $iconName = '';

        do {
            $iconName = Str::random(16) . '.webp';
            $iconPath = $folder . '/' . $iconName;
        } while (Section::where('icon', $iconPath)->exists());

        $manager = new ImageManager(new Driver());

        $originalSizeKB = $icon->getSize() / 1024;

        if ($originalSizeKB <= self::MAX_ICON_SIZE_KB) {

            $img = $manager->read($icon->getRealPath());
            $encoded = $img->toWebp(90);

            Storage::disk('public')->put($iconPath, $encoded);

        } else {

            $img = $manager->read($icon->getRealPath());

            $img->resize(128, 128, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            $quality = 85;
            $encoded = null;

            do {
                $encoded = $img->toWebp($quality);
                $currentSizeKB = strlen($encoded) / 1024;

                if ($currentSizeKB > self::MAX_ICON_SIZE_KB) {
                    $quality -= 5;
                }

                if ($quality < 50) {
                    break;
                }
            } while ($currentSizeKB > self::MAX_ICON_SIZE_KB && $quality >= 50);

            Storage::disk('public')->put($iconPath, $encoded);
        }

        return $iconPath;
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