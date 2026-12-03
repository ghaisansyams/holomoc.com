<?php

namespace App\Support;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

/** Writes uploads to the public disk, shrinks images, and keeps one row per distinct file. */
class MediaStore
{
    public const IMAGE_MIMES = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml'];
    public const VIDEO_MIMES = ['video/mp4', 'video/webm'];
    private const MAX_EDGE = 2400;

    public static function upload(UploadedFile $file, ?string $folder = null, ?string $alt = null): Media
    {
        $mime = $file->getMimeType() ?: 'application/octet-stream';
        $bytes = file_get_contents($file->getRealPath());
        $hash = sha1($bytes);

        if ($dupe = Media::where('hash', $hash)->first()) {
            return $dupe;
        }

        $type = in_array($mime, self::VIDEO_MIMES, true) ? 'video' : 'image';
        $ext = self::extension($mime, $file->getClientOriginalExtension());
        $dir = 'media/' . date('Y/m');
        $name = Str::lower(Str::random(16)) . '.' . $ext;
        $path = $dir . '/' . $name;
        [$w, $h, $thumb] = [null, null, null];

        if ($type === 'image' && $mime !== 'image/svg+xml' && $mime !== 'image/gif') {
            [$bytes, $w, $h] = self::shrink($bytes, $mime);
            $thumb = self::thumb($bytes, $dir, $name);
        } elseif ($mime === 'image/svg+xml') {
            $bytes = self::cleanSvg($bytes);
        }

        Storage::disk('public')->put($path, $bytes);

        return Media::create([
            'type' => $type, 'path' => $path, 'thumb' => $thumb, 'original_name' => Str::limit($file->getClientOriginalName(), 190, ''),
            'mime' => $mime, 'size' => strlen($bytes), 'width' => $w, 'height' => $h,
            'alt' => $alt, 'folder' => $folder, 'hash' => $hash, 'uploaded_by' => Auth::id(),
        ]);
    }

    /** Swap the file behind an existing library entry; every place that uses it updates at once. */
    public static function replace(Media $media, UploadedFile $file): Media
    {
        $new = self::upload($file, $media->folder);
        if ($new->id === $media->id) return $media;
        $keep = $media->only(['alt', 'folder']);
        $old = [$media->path, $media->thumb];
        $media->update([
            'type' => $new->type, 'path' => $new->path, 'thumb' => $new->thumb, 'mime' => $new->mime, 'size' => $new->size,
            'width' => $new->width, 'height' => $new->height, 'hash' => $new->hash, 'original_name' => $new->original_name,
        ] + $keep);
        // The throw-away row created by upload() shares its files with $media now.
        Media::whereKey($new->id)->delete();
        foreach ($old as $f) if ($f && $f !== $media->path && $f !== $media->thumb) Storage::disk('public')->delete($f);
        return $media->refresh();
    }

    /** Library entry for a file that already sits on the public disk (imports, legacy uploads). */
    public static function register(string $path, ?string $alt = null, ?string $folder = null): ?Media
    {
        $disk = Storage::disk('public');
        if (!$disk->exists($path)) return null;
        if ($m = Media::where('path', $path)->first()) return $m;
        $bytes = $disk->get($path);
        $hash = sha1($bytes);
        $mime = $disk->mimeType($path) ?: 'image/jpeg';
        [$w, $h] = @getimagesizefromstring($bytes) ?: [null, null];
        return Media::create([
            'type' => str_starts_with($mime, 'video/') ? 'video' : 'image', 'path' => $path, 'original_name' => basename($path), 'mime' => $mime,
            'size' => strlen($bytes), 'width' => $w, 'height' => $h, 'alt' => $alt, 'folder' => $folder, 'hash' => $hash,
        ]);
    }

    public static function embed(string $url, ?string $alt = null): Media
    {
        return Media::firstOrCreate(['type' => 'embed', 'url' => $url], ['alt' => $alt, 'mime' => 'text/html', 'uploaded_by' => Auth::id()]);
    }

    public static function delete(Media $media): void
    {
        foreach ([$media->path, $media->thumb] as $f) if ($f) Storage::disk('public')->delete($f);
        $media->delete();
    }

    private static function extension(string $mime, string $fallback): string
    {
        return match ($mime) {
            'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif',
            'image/svg+xml' => 'svg', 'video/mp4' => 'mp4', 'video/webm' => 'webm',
            default => preg_replace('/[^a-z0-9]/', '', Str::lower($fallback)) ?: 'bin',
        };
    }

    private static function shrink(string $bytes, string $mime): array
    {
        $img = (new ImageManager(new Driver()))->read($bytes);
        $w = $img->width();
        $h = $img->height();
        if (max($w, $h) > self::MAX_EDGE) {
            $img->scaleDown(self::MAX_EDGE, self::MAX_EDGE);
            $w = $img->width();
            $h = $img->height();
            $bytes = (string) match ($mime) { 'image/png' => $img->toPng(), 'image/webp' => $img->toWebp(84), default => $img->toJpeg(84) };
        }
        return [$bytes, $w, $h];
    }

    private static function thumb(string $bytes, string $dir, string $name): ?string
    {
        try {
            $img = (new ImageManager(new Driver()))->read($bytes)->scaleDown(640, 640);
            $path = $dir . '/t-' . pathinfo($name, PATHINFO_FILENAME) . '.webp';
            Storage::disk('public')->put($path, (string) $img->toWebp(78));
            return $path;
        } catch (\Throwable) {
            return null;
        }
    }

    /** Uploaded SVGs are served from our origin, so strip anything executable. */
    private static function cleanSvg(string $svg): string
    {
        $svg = preg_replace('#<script\b.*?</script>#is', '', $svg);
        $svg = preg_replace('#\son[a-z]+\s*=\s*("[^"]*"|\'[^\']*\')#i', '', $svg);
        $svg = preg_replace('#(href|xlink:href)\s*=\s*("|\')\s*javascript:[^"\']*\2#i', '', $svg);
        return $svg;
    }
}
