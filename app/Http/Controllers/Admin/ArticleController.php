<?php

namespace App\Http\Controllers\Admin;

use App\Models\Tag;
use App\Models\Article;
use App\Models\ArticleTag;
use App\Models\ArticleImage;
use App\Models\ArticleVideo;
use App\Rules\NotReservedSlug;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Article::with('articleImages')->where('status', 1)->orderBy('created_at', 'DESC');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('thumbnail', function ($row) {
                    $image = $row->articleImages->first();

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
                ->addColumn('article_status', function ($row) {
                    if ($row->article_status == 1) {
                        return '<span class="badge bg-success">Published</span>';
                    }
                    return '<span class="badge bg-secondary">Draft</span>';
                })
                ->addColumn('action', function ($row) {
                    $publishLabel = $row->article_status == 1 ? 'Unpublish' : 'Publish';
                    $publishClass = $row->article_status == 1 ? 'btn-warning' : 'btn-success';

                    $html = '<div style="display: flex; flex-wrap: nowrap; gap: 3px;">';
                    $html .= '<button type="button" class="btn ' . $publishClass . ' publish"
                        data-id="' . $row->id . '"
                        data-name="' . $row->name . '"
                        data-status="' . $row->article_status . '">' . $publishLabel . '</button>';
                    $html .= '<button type="button" class="btn btn-primary edit" data-id="' . $row->id . '">Edit</button>';
                    $html .= '<button type="button" class="btn btn-danger delete" data-id="' . $row->id . '" data-name="' . $row->name . '">Delete</button>';
                    $html .= '</div>';

                    return $html;
                })
                ->rawColumns(['thumbnail', 'summary', 'article_status', 'action'])
                ->make(true);
        }

        $tags = Tag::where('status', 1)->orderBy('name', 'ASC')->get();

        return view('admin.article', compact('tags'));
    }

    public function create() {}

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => ['required', 'string', 'max:255', new NotReservedSlug()],
                'description' => 'required|string',
                'summary' => 'required|string|max:255',
                'seo_title' => 'nullable|string|max:160',
                'seo_description' => 'nullable|string|max:320',
                'images' => 'required|array|min:1',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
                'youtube_urls' => 'nullable|array',
                'youtube_urls.*' => 'nullable|string|url',
                'tags' => 'nullable|array',
                'tags.*' => 'nullable|string|max:100',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $article = Article::create([
                'name' => $request['name'],
                'slug' => $this->generateUniqueSlug(Article::class, $request->name),
                'description' => $request['description'],
                'summary' => $request['summary'],
                'seo_title' => $request['seo_title'] ?: null,
                'seo_description' => $request['seo_description'] ?: null,
                'article_status' => 0,
            ]);

            if ($request->hasFile('images')) {
                $this->uploadImages($request->file('images'), $article->id);
            }

            if ($request->has('youtube_urls')) {
                $this->saveYoutubeVideos($request->youtube_urls, $article->id);
            }

            if ($request->has('tags') && !empty($request->tags)) {
                $this->syncTags($request->tags, $article->id);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        $article = Article::with(['articleImages', 'articleVideos', 'tags'])->find($id);

        if (!$article) {
            return response()->json(['error' => 'Article not found.'], 404);
        }

        $article->images_data = $article->articleImages->map(function ($image) {
            return [
                'id' => $image->id,
                'name' => basename($image->image),
                'url' => Storage::url($image->image),
                'size' => Storage::exists('public/' . $image->image)
                    ? Storage::size('public/' . $image->image)
                    : 0,
            ];
        });

        $article->videos_data = $article->articleVideos->map(function ($video) {
            return [
                'id' => $video->id,
                'url' => $video->youtube_url,
            ];
        });

        $article->tag_list = $article->tags->map(function ($tag) {
            return [
                'id' => $tag->id,
                'name' => $tag->name,
            ];
        });

        return response()->json($article);
    }

    public function edit($id) {}

    public function update(Request $request, $id)
    {
        try {
            $article = Article::find($id);

            if (!$article) {
                return response()->json(['error' => 'Article not found.'], 404);
            }

            $validator = Validator::make($request->all(), [
                'name' => ['required', 'string', 'max:255', new NotReservedSlug()],
                'description' => 'required|string',
                'summary' => 'required|string|max:255',
                'seo_title' => 'nullable|string|max:160',
                'seo_description' => 'nullable|string|max:320',
                'images' => 'nullable|array',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
                'deleted_images' => 'nullable|array',
                'deleted_images.*' => 'integer|exists:article_images,id',
                'youtube_urls' => 'nullable|array',
                'youtube_urls.*' => 'nullable|string|url',
                'tags' => 'nullable|array',
                'tags.*' => 'nullable|string|max:100',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $currentImagesCount = $article->articleImages()->count();
            $deletedImagesCount = $request->has('deleted_images') ? count($request->deleted_images) : 0;
            $newImagesCount = $request->hasFile('images') ? count($request->file('images')) : 0;
            $finalImagesCount = $currentImagesCount - $deletedImagesCount + $newImagesCount;

            if ($finalImagesCount < 1) {
                return response()->json([
                    'errors' => ['images' => ['Article must have at least one image.']],
                ], 422);
            }

            $article->update([
                'name' => $request['name'],
                'slug' => $this->generateUniqueSlug(Article::class, $request->name, $article->id),
                'description' => $request['description'],
                'summary' => $request['summary'],
                'seo_title' => $request['seo_title'] ?: null,
                'seo_description' => $request['seo_description'] ?: null,
            ]);

            if ($request->has('deleted_images') && !empty($request->deleted_images)) {
                $this->deleteImages($request->deleted_images);
            }

            if ($request->hasFile('images')) {
                $this->uploadImages($request->file('images'), $article->id);
            }

            ArticleVideo::where('article_id', $article->id)->delete();

            if ($request->has('youtube_urls')) {
                $this->saveYoutubeVideos($request->youtube_urls, $article->id);
            }

            ArticleTag::where('article_id', $article->id)->delete();

            if ($request->has('tags') && !empty($request->tags)) {
                $this->syncTags($request->tags, $article->id);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function publish(Request $request, $id)
    {
        try {
            $article = Article::find($id);

            if (!$article) {
                return response()->json(['success' => false, 'message' => 'Article not found.'], 404);
            }

            $article->update([
                'article_status' => $request->input('article_status', 0),
            ]);

            $label = $article->article_status == 1 ? 'published' : 'unpublished';

            return response()->json(['success' => true, 'message' => 'Article ' . $label . ' successfully.']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $article = Article::find($id);

            if (!$article) {
                return response()->json(['success' => false, 'message' => 'Article not found.'], 404);
            }

            $article->update(['status' => 0]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    private function syncTags(array $tags, int $articleId)
    {
        foreach ($tags as $tagName) {
            $tagName = trim($tagName);
            if (empty($tagName)) continue;

            $tag = Tag::firstOrCreate(
                ['slug' => Str::slug($tagName)],
                ['name' => $tagName, 'status' => 1]
            );

            ArticleTag::create([
                'article_id' => $articleId,
                'tag_id' => $tag->id,
            ]);
        }
    }

    private function uploadImages(array $images, int $articleId)
    {
        foreach ($images as $image) {
            $imageData = $this->storeImage($image);

            ArticleImage::create([
                'article_id' => $articleId,
                'image' => $imageData['imagePath'],
            ]);
        }
    }

    private function storeImage($image)
    {
        $folder = 'articles';

        do {
            $imageName = Str::random(16) . '.' . $image->getClientOriginalExtension();
            $imagePath = $folder . '/' . $imageName;
        } while (ArticleImage::where('image', $imagePath)->exists());

        Storage::disk('public')->put($imagePath, file_get_contents($image));

        return ['imagePath' => $imagePath];
    }

    private function deleteImages(array $imageIds)
    {
        $images = ArticleImage::whereIn('id', $imageIds)->get();

        foreach ($images as $image) {
            if (Storage::disk('public')->exists($image->image)) {
                Storage::disk('public')->delete($image->image);
            }

            $image->delete();
        }
    }

    private function saveYoutubeVideos(array $urls, int $articleId)
    {
        foreach ($urls as $url) {
            if (!empty($url)) {
                ArticleVideo::create([
                    'article_id' => $articleId,
                    'youtube_url' => $url,
                ]);
            }
        }
    }

    private function generateUniqueSlug(string $model, string $name, $id = null)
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