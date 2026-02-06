<?php

namespace App\Http\Controllers\Admin;

use App\Models\Game;
use App\Models\GameImage;
use App\Models\GameVideo;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class GameController extends Controller
{
    public function index(Request $request) {
        if ($request->ajax()) {
            $data = Game::with('gameImages')->where('status', 1)->orderBy('created_at', 'DESC');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('thumbnail', function ($row) {
                    $image = $row->gameImages->first();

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
               ->addColumn('price', function ($row) {
                    return '<span class="badge bg-success">Rp ' .
                        number_format((float) $row->price, 0, ',', '.') .
                    '</span>';
                })
                ->addColumn('action', function ($row) {
                    $html = '<div class="" style="display: flex; flex-wrap: nowrap; gap: 3px; !important">';
                    $html .= '<button type="button" class="btn btn-primary edit" data-id="' . $row->id . '">Edit</button>';
                    $html .= '<button type="button" class="btn btn-danger delete" data-id="' . $row->id . '" data-name="' . $row->name . '">Delete</button>';
                    $html .= '</div>';

                    return $html;
                })
                ->rawColumns(['thumbnail', 'price', 'summary', 'action'])
                ->make(true);
        }

        return view('admin.game');
    }

    public function create() {}

    public function store(Request $request) {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'summary' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
                'images' => 'required|array|min:1',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
                'download_url' => 'required|string',
                'youtube_urls' => 'nullable|array',
                'youtube_urls.*' => 'nullable|string|url',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $game = Game::create([
                'name' => $request['name'],
                'slug' => $this->generateUniqueSlug(Game::class, $request->name),
                'description' => $request['description'],
                'summary' => $request['summary'],
                'price' => $request->price,
                'download_url' => $request['download_url'],
            ]);

            if ($request->hasFile('images')) {
                $this->uploadImages($request->file('images'), $game->id);
            }

            if ($request->has('youtube_urls')) {
                $this->saveYoutubeVideos($request->youtube_urls, $game->id);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show($id) {
        $game = Game::with(['gameImages', 'gameVideos'])->find($id);

        if (!$game) {
            return response()->json(['error' => 'Game not found.'], 404);
        }

        $game->images_data = $game->gameImages->map(function($image) {
            return [
                'id' => $image->id,
                'name' => basename($image->image),
                'url' => Storage::url($image->image),
                'size' => Storage::exists('public/' . $image->image) 
                    ? Storage::size('public/' . $image->image) 
                    : 0
            ];
        });

        $game->videos_data = $game->gameVideos->map(function($video) {
            return [
                'id' => $video->id,
                'url' => $video->youtube_url,
            ];
        });

        return response()->json($game);
    }

    public function edit($id) {}

    public function update(Request $request, $id) {
        try {
            $game = Game::find($id);

            if (!$game) {
                return response()->json(['error' => 'Game not found.'], 404);
            }

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'summary' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
                'images' => 'nullable|array',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
                'deleted_images' => 'nullable|array',
                'deleted_images.*' => 'integer|exists:game_images,id',
                'download_url' => 'required|string',
                'youtube_urls' => 'nullable|array',
                'youtube_urls.*' => 'nullable|string|url',
                'deleted_videos' => 'nullable|array',
                'deleted_videos.*' => 'integer|exists:game_videos,id',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $currentImagesCount = $game->gameImages()->count();
            $deletedImagesCount = $request->has('deleted_images') ? count($request->deleted_images) : 0;
            $newImagesCount = $request->hasFile('images') ? count($request->file('images')) : 0;
            
            $finalImagesCount = $currentImagesCount - $deletedImagesCount + $newImagesCount;
            
            if ($finalImagesCount < 1) {
                return response()->json([
                    'errors' => ['images' => ['Game must have at least one image.']]
                ], 422);
            }

            $game->update([
                'name' => $request['name'],
                'slug' => $this->generateUniqueSlug(Game::class, $request->name, $game->id),
                'description' => $request['description'],
                'summary' => $request['summary'],
                'price' => $request->price,
                'download_url' => $request['download_url'],
            ]);

            if ($request->has('deleted_images') && !empty($request->deleted_images)) {
                $this->deleteImages($request->deleted_images);
            }

            if ($request->hasFile('images')) {
                $this->uploadImages($request->file('images'), $game->id);
            }

            // PERBAIKAN: Hapus video yang ditandai untuk dihapus
            if ($request->has('deleted_videos') && !empty($request->deleted_videos)) {
                $this->deleteVideos($request->deleted_videos);
            }

            // PERBAIKAN: Hapus semua video yang tidak ada di deleted_videos, lalu simpan yang baru
            // Ambil ID video yang tetap ada (tidak dihapus)
            $deletedVideoIds = $request->deleted_videos ?? [];
            
            // Hapus semua video lama kecuali yang baru saja dihapus sudah di-handle di atas
            // Kita perlu hapus semua video lama dan simpan ulang dari form
            $existingVideoIds = $game->gameVideos()->pluck('id')->toArray();
            $videoIdsToKeep = array_diff($existingVideoIds, $deletedVideoIds);
            
            // Hapus semua video lama
            GameVideo::where('game_id', $game->id)->delete();
            
            // Simpan video baru dari form
            if ($request->has('youtube_urls')) {
                $this->saveYoutubeVideos($request->youtube_urls, $game->id);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id) {
        try {
            $game = Game::find($id);

            if (!$game) {
                return response()->json(['success' => false, 'message' => 'Game not found.'], 404);
            }

            $game->update([
                'status' => 0,
            ]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    private function uploadImages($images, $gameId)
    {
        foreach ($images as $image) {
            $imageData = $this->storeImage($image);

            GameImage::create([
                'game_id' => $gameId,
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
        } while (GameImage::where('image', $imagePath)->exists());

        Storage::disk('public')->put($imagePath, file_get_contents($image));

        return [
            'imagePath' => $imagePath,
        ];
    }

    private function deleteImages($imageIds)
    {
        $images = GameImage::whereIn('id', $imageIds)->get();

        foreach ($images as $image) {
            if (Storage::disk('public')->exists($image->image)) {
                Storage::disk('public')->delete($image->image);
            }

            $image->delete();
        }
    }

    private function saveYoutubeVideos($urls, $gameId)
    {
        foreach ($urls as $url) {
            if (!empty($url)) {
                GameVideo::create([
                    'game_id' => $gameId,
                    'youtube_url' => $url,
                ]);
            }
        }
    }

    private function deleteVideos($videoIds)
    {
        GameVideo::whereIn('id', $videoIds)->delete();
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