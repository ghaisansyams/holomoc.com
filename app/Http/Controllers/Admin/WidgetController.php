<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Widget;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class WidgetController extends Controller
{
    private const MAX_ICON_SIZE_KB = 50;

    public function index(Request $request) {
        if ($request->ajax()) {
            $data = Widget::where('status', 1)->orderBy('created_at', 'DESC');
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

        return view('admin.widget');
    }

    // public function create() {}

    // public function store(Request $request) {
    //     try {
    //         $validator = Validator::make($request->all(), [
    //             'name' => 'required|string|max:255',
    //             'icon' => 'required|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
    //         ]);

    //         if ($validator->fails()) {
    //             return response()->json(['errors' => $validator->errors()], 422);
    //         }

    //         if ($request->hasFile('icon')) {
    //             $image = $request->file('icon');
    //             list($width, $height) = getimagesize($image->getRealPath());
                
    //             if ($width != $height) {
    //                 return response()->json([
    //                     'errors' => ['icon' => ['Icon image must have a 1:1 aspect ratio (square image).']]
    //                 ], 422);
    //             }
    //         }

    //         $iconPath = $this->storeIcon($request->file('icon'));

    //         Widget::create([
    //             'name' => $request->name,
    //             'icon' => $iconPath,
    //         ]);

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Widget created successfully!'
    //         ]);
    //     } catch (\Exception $e) {
    //         return response()->json(['error' => $e->getMessage()], 500);
    //     }
    // }

    public function show($id) {
        $widget = Widget::find($id);

        if (!$widget) {
            return response()->json(['error' => 'Widget not found.'], 404);
        }

        $widget->icon_url = $widget->icon ? Storage::url($widget->icon) : null;

        return response()->json($widget);
    }

    public function edit($id) {}

    public function update(Request $request, $id) {
        try {
            $widget = Widget::find($id);

            if (!$widget) {
                return response()->json(['error' => 'Widget not found.'], 404);
            }

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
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

            $widget->update([
                'name' => $request->name,
            ]);

            if ($request->hasFile('icon')) {
                if ($widget->icon && Storage::disk('public')->exists($widget->icon)) {
                    Storage::disk('public')->delete($widget->icon);
                }

                $iconPath = $this->storeIcon($request->file('icon'));
                $widget->update(['icon' => $iconPath]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Widget updated successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id) {
        try {
            $widget = Widget::find($id);

            if (!$widget) {
                return response()->json(['success' => false, 'message' => 'Widget not found.'], 404);
            }

            if ($widget->icon && Storage::disk('public')->exists($widget->icon)) {
                Storage::disk('public')->delete($widget->icon);
            }

            $widget->update([
                'status' => 0,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Widget deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    private function storeIcon($icon)
    {
        $folder = 'widgets';
        $iconName = '';

        do {
            $iconName = Str::random(16) . '.webp';
            $iconPath = $folder . '/' . $iconName;
        } while (Widget::where('icon', $iconPath)->exists());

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
}