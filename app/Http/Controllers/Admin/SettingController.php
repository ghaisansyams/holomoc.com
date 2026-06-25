<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\SocialMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class SettingController extends Controller
{
    private const MAX_ICON_SIZE_KB = 50;

    public function index(Request $request) {
        if ($request->ajax()) {
            $data = Setting::where('status', 1)->orderBy('created_at', 'DESC');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $html = '<div class="" style="display: flex; flex-wrap: nowrap; gap: 3px; !important">';
                    $html .= '<button type="button" class="btn btn-primary edit" data-id="' . $row->id . '">Edit</button>';
                    $html .= '</div>';
                    return $html;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.setting');
    }

    public function create() {}

    public function store(Request $request) {}

    public function show($id) {
        $setting = Setting::with(['socialMedia' => function ($q) {
            $q->where('status', 1);
        }])->find($id);

        if (!$setting) {
            return response()->json(['error' => 'Setting not found.'], 404);
        }

        $setting->socialMedia->each(function ($sm) {
            $sm->icon_url = $sm->icon ? Storage::url($sm->icon) : null;
        });

        return response()->json($setting);
    }

    public function edit($id) {}

    public function update(Request $request, $id) {
        try {
            $setting = Setting::find($id);

            if (!$setting) {
                return response()->json(['error' => 'Setting not found.'], 404);
            }

            $request->validate([
                'email' => 'required|email',
                'phone_number' => 'required',
                'address' => 'required',
                'title' => 'required',
                'subtitle' => 'required',
                'background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
                'description' => 'required',
                'description_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
                'description_summary' => 'required',
                'brochure' => 'nullable|mimes:pdf|max:12288',
                'bank' => 'required',
                'account_name' => 'required',
                'account_number' => 'required',
                'social_media.*.name' => 'required|string|max:255',
                'social_media.*.url' => 'required|url',
                'social_media.*.icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
            ]);

            $data = [
                'email' => $request->email,
                'phone_number' => $request->phone_number,
                'address' => $request->address,
                'map_url' => $request->map_url,
                'title' => $request->title,
                'subtitle' => $request->subtitle,
                'description' => $request->description,
                'description_summary' => $request->description_summary,
                'bank' => $request->bank,
                'account_name' => $request->account_name,
                'account_number' => $request->account_number,
                'show_digital_products' => $request->has('show_digital_products') ? 1 : 0,
                'show_games' => $request->has('show_games') ? 1 : 0,
                'show_equipments' => $request->has('show_equipments') ? 1 : 0,
                'show_articles' => $request->has('show_articles') ? 1 : 0,
            ];

            if ($request->hasFile('background_image')) {
                if ($setting->background_image && Storage::disk('public')->exists($setting->background_image)) {
                    Storage::disk('public')->delete($setting->background_image);
                }
                $backgroundImage = $request->file('background_image');
                $backgroundImageName = time() . '-background-' . $backgroundImage->getClientOriginalName();
                $data['background_image'] = $backgroundImage->storeAs('settings', $backgroundImageName, 'public');
            }

            if ($request->hasFile('description_image')) {
                if ($setting->description_image && Storage::disk('public')->exists($setting->description_image)) {
                    Storage::disk('public')->delete($setting->description_image);
                }
                $descriptionImage = $request->file('description_image');
                $descriptionImageName = time() . '-description-' . $descriptionImage->getClientOriginalName();
                $data['description_image'] = $descriptionImage->storeAs('settings', $descriptionImageName, 'public');
            }

            if ($request->hasFile('brochure')) {
                if ($setting->brochure && Storage::disk('public')->exists($setting->brochure)) {
                    Storage::disk('public')->delete($setting->brochure);
                }
                $brochure = $request->file('brochure');
                $brochureName = time() . '-brochure-' . $brochure->getClientOriginalName();
                $data['brochure'] = $brochure->storeAs('settings', $brochureName, 'public');
            }

            $setting->update($data);

            Cache::forget('app_setting');

            $deletedIds = $request->input('deleted_social_media', []);
            if (!empty($deletedIds)) {
                $toDelete = SocialMedia::whereIn('id', $deletedIds)->where('setting_id', $setting->id)->get();
                foreach ($toDelete as $sm) {
                    if ($sm->icon && Storage::disk('public')->exists($sm->icon)) {
                        Storage::disk('public')->delete($sm->icon);
                    }
                    $sm->update(['status' => 0]);
                }
            }

            $socialMediaItems = $request->input('social_media', []);
            $socialMediaFiles = $request->file('social_media', []);

            foreach ($socialMediaItems as $index => $item) {
                $smId = $item['id'] ?? null;
                $iconPath = null;

                if (isset($socialMediaFiles[$index]['icon'])) {
                    $iconFile = $socialMediaFiles[$index]['icon'];
                    list($w, $h) = getimagesize($iconFile->getRealPath());
                    if ($w != $h) {
                        return response()->json([
                            'errors' => ['social_media.' . $index . '.icon' => ['Icon image must have a 1:1 aspect ratio (square image).']]
                        ], 422);
                    }
                    $iconPath = $this->storeIcon($iconFile);
                }

                if ($smId) {
                    $sm = SocialMedia::find($smId);
                    if ($sm && $sm->setting_id == $setting->id) {
                        $updateData = [
                            'name' => $item['name'],
                            'url' => $item['url'],
                        ];
                        if ($iconPath) {
                            if ($sm->icon && Storage::disk('public')->exists($sm->icon)) {
                                Storage::disk('public')->delete($sm->icon);
                            }
                            $updateData['icon'] = $iconPath;
                        }
                        $sm->update($updateData);
                    }
                } else {
                    if (!$iconPath && isset($socialMediaFiles[$index]['icon'])) {
                        $iconPath = $this->storeIcon($socialMediaFiles[$index]['icon']);
                    }
                    SocialMedia::create([
                        'setting_id' => $setting->id,
                        'name' => $item['name'],
                        'url' => $item['url'],
                        'icon' => $iconPath ?? '',
                    ]);
                }
            }

            return response()->json(['success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    public function destroy($id) {
        try {
            $setting = Setting::find($id);

            if (!$setting) {
                return response()->json(['success' => false, 'message' => 'Setting not found.'], 404);
            }

            $setting->update(['status' => 0]);

            return response()->json(['success' => true]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
    }

    private function storeIcon($icon)
    {
        $folder = 'social_media';
        $iconName = '';

        do {
            $iconName = Str::random(16) . '.webp';
            $iconPath = $folder . '/' . $iconName;
        } while (SocialMedia::where('icon', $iconPath)->exists());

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