<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Support\MediaStore;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function index()
    {
        return view('admin.media', ['total' => Media::count()]);
    }

    public function list(Request $request)
    {
        $q = Media::query()->latest('id')
            ->when($request->query('type') && in_array($request->query('type'), ['image', 'video', 'embed', 'file'], true), fn ($x) => $x->where('type', $request->query('type')))
            ->when(trim((string) $request->query('q')) !== '', function ($x) use ($request) {
                $t = '%' . str_replace(['%', '_'], ['\\%', '\\_'], trim($request->query('q'))) . '%';
                $x->where(fn ($y) => $y->where('original_name', 'like', $t)->orWhere('alt', 'like', $t)->orWhere('folder', 'like', $t));
            });
        $p = $q->paginate(40);
        return response()->json(['data' => $p->items(), 'next' => $p->hasMorePages(), 'total' => $p->total()]);
    }

    public function show(Media $media)
    {
        return response()->json(['usages' => $media->usages()]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'files' => 'required|array|min:1|max:20',
            'files.*' => 'file|mimetypes:' . implode(',', array_merge(MediaStore::IMAGE_MIMES, MediaStore::VIDEO_MIMES)) . '|max:51200',
        ]);
        $out = [];
        $skipped = 0;
        foreach ($request->file('files') as $f) {
            $before = Media::count();
            $m = MediaStore::upload($f, $request->input('folder'));
            if (Media::count() === $before) $skipped++;
            $out[] = $m;
        }
        return response()->json(['data' => $out, 'skipped' => $skipped], 201);
    }

    public function embed(Request $request)
    {
        $data = $request->validate(['url' => ['required', 'url', 'max:300', 'regex:#^https://(www\.)?(youtube\.com|youtu\.be|vimeo\.com)/#i']]);
        return response()->json(MediaStore::embed($data['url']), 201);
    }

    public function update(Request $request, Media $media)
    {
        $data = $request->validate(['alt' => 'nullable|string|max:190', 'folder' => 'nullable|string|max:80']);
        $media->update($data);
        return response()->json($media);
    }

    public function replace(Request $request, Media $media)
    {
        $request->validate(['file' => 'required|file|mimetypes:' . implode(',', array_merge(MediaStore::IMAGE_MIMES, MediaStore::VIDEO_MIMES)) . '|max:51200']);
        abort_if($media->type === 'embed', 422, 'Embeds have no file to replace.');
        return response()->json(MediaStore::replace($media, $request->file('file')));
    }

    public function destroy(Media $media)
    {
        MediaStore::delete($media);
        return response()->json(['ok' => true]);
    }
}
