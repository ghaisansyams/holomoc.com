<?php

namespace App\Support;

use App\Models\SiteContent;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * Entry point for CMS-managed documents (home, nav, brand).
 * Public pages read the published copy; admins in preview mode read the draft.
 */
class Cms
{
    private static array $memo = [];

    public static function previewing(): bool
    {
        return Auth::check() && (int) Auth::user()->role === 0 && (bool) session('cms.preview');
    }

    /** Run a callback with another application language, then restore the current one. */
    public static function withLocale(string $locale, \Closure $fn): mixed
    {
        $previous = app()->getLocale();
        app()->setLocale($locale);
        try {
            return $fn();
        } finally {
            app()->setLocale($previous);
        }
    }

    /** Storage key of a document: English uses the plain key, other languages get a suffix ("home:id"). */
    public static function storeKey(string $key, string $locale = 'en'): string
    {
        return $locale === 'en' ? $key : $key . ':' . $locale;
    }

    /** Document as the current visitor should see it, in the visitor's language, merged over code defaults. */
    public static function doc(string $key): array
    {
        $locale = app()->getLocale();
        $mode = self::previewing() ? 'draft' : 'published';
        return self::$memo[$key . '|' . $locale . '|' . $mode] ??= self::resolve($key, $locale, $mode);
    }

    /** Own language version if saved, else the English version (so edits are never lost), else that language's defaults. */
    private static function resolve(string $key, string $locale, string $mode): array
    {
        $raw = self::raw(self::storeKey($key, $locale), $mode);
        if ($raw === null && $locale !== 'en') {
            $raw = self::raw($key, $mode);
        }
        return self::merge(CmsDefaults::for($key), $raw ?? []);
    }

    /** Stored JSON for a document (null when nothing was ever saved). */
    public static function raw(string $key, string $which): ?array
    {
        $row = SiteContent::where('key', $key)->first();
        if (!$row) return null;
        return $which === 'draft' ? ($row->draft ?? $row->published) : $row->published;
    }

    /** Document as the admin edits it in one language: draft if any, else published, else defaults. */
    public static function editable(string $key, string $locale = 'en'): array
    {
        return self::withLocale($locale, function () use ($key, $locale) {
            $raw = self::raw(self::storeKey($key, $locale), 'draft');
            if ($raw === null && $locale !== 'en') $raw = self::raw($key, 'draft');
            return self::merge(CmsDefaults::for($key), $raw ?? []);
        });
    }

    public static function row(string $key, string $locale = 'en'): ?SiteContent
    {
        return SiteContent::where('key', self::storeKey($key, $locale))->first();
    }

    public static function saveDraft(string $key, array $data, string $locale = 'en'): SiteContent
    {
        self::$memo = [];
        return SiteContent::updateOrCreate(['key' => self::storeKey($key, $locale)], ['draft' => $data, 'updated_by' => Auth::id()]);
    }

    public static function publish(string $key, string $locale = 'en'): ?SiteContent
    {
        self::$memo = [];
        $row = self::row($key, $locale);
        if (!$row || $row->draft === null) return $row;
        $row->update(['published' => $row->draft, 'published_at' => now(), 'updated_by' => Auth::id()]);
        return $row;
    }

    /** Drop the draft and go back to what is live (or to defaults). */
    public static function discard(string $key, string $locale = 'en'): void
    {
        self::$memo = [];
        $row = self::row($key, $locale);
        if ($row) $row->update(['draft' => $row->published]);
    }

    /** Take the document offline: public pages fall back to code defaults. */
    public static function unpublish(string $key, string $locale = 'en'): void
    {
        self::$memo = [];
        SiteContent::where('key', self::storeKey($key, $locale))->update(['published' => null, 'published_at' => null]);
    }

    /** Associative arrays merge recursively; lists are replaced as a whole. */
    public static function merge(array $base, array $over): array
    {
        foreach ($over as $k => $v) {
            if (is_array($v) && isset($base[$k]) && is_array($base[$k]) && !array_is_list($v) && !array_is_list($base[$k])) {
                $base[$k] = self::merge($base[$k], $v);
            } else {
                $base[$k] = $v;
            }
        }
        return $base;
    }

    /** Public URL for a stored media path, an absolute URL, or a site-relative asset. */
    /**
     * Hero background pool: the images the client picked, else the one image they uploaded, else the three Holomoc
     * photos that ship with the site (showroom, warehouse at night, mezzanine). One of them is shown per visit.
     *
     * @return string[]
     */
    public static function heroPool(array $hero): array
    {
        $pool = array_values(array_filter(array_map(fn ($r) => is_array($r) ? (string) ($r['image'] ?? '') : '', (array) ($hero['images'] ?? []))));
        if (!$pool && !empty($hero['image'])) $pool = [(string) $hero['image']];
        if (!$pool) {
            foreach (['hero-showroom.jpg', 'hero-warehouse.jpg', 'hero-mezzanine.jpg'] as $f) {
                if (is_file(public_path('revamp/hero/' . $f))) $pool[] = '/revamp/hero/' . $f;
            }
        }

        return $pool;
    }

    public static function img(?string $path, ?string $fallback = null): ?string
    {
        if (!$path) return $fallback;
        if (preg_match('#^(https?:)?//#', $path)) return $path;
        if (str_starts_with($path, '/')) return asset(ltrim($path, '/'));
        return asset('storage/' . ltrim($path, '/'));
    }

    /** Keep a small set of formatting tags and drop everything else (rich text from the CMS). */
    public static function clean(?string $html): string
    {
        if (!$html) return '';
        $html = strip_tags($html, '<p><br><ul><ol><li><strong><b><em><i><a><h3><h4><blockquote>');
        $dom = new \DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8"?><div id="r">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        $xp = new \DOMXPath($dom);
        foreach ($xp->query('//*[@id="r"]//*') as $el) {
            foreach (iterator_to_array($el->attributes) as $attr) {
                $keep = $el->nodeName === 'a' && $attr->name === 'href' && preg_match('#^(https?://|mailto:|/|\#)#i', trim($attr->value));
                if (!$keep) $el->removeAttribute($attr->name);
            }
            if ($el->nodeName === 'a') $el->setAttribute('rel', 'noopener');
        }
        $root = $dom->getElementById('r') ?? $xp->query('//*[@id="r"]')->item(0);
        $out = '';
        foreach ($root?->childNodes ?? [] as $n) $out .= $dom->saveHTML($n);
        return $out;
    }

    /** CSS custom properties for a hex accent colour (empty string when invalid). */
    public static function accentVars(?string $hex): string
    {
        if (!$hex || !preg_match('/^#[0-9a-f]{6}$/i', $hex)) return '';
        [$r, $g, $b] = sscanf($hex, '#%02x%02x%02x');
        $mix = fn (int $t, float $a) => sprintf('#%02x%02x%02x', round($r + ($t - $r) * $a), round($g + ($t - $g) * $a), round($b + ($t - $b) * $a));
        return '--ember:' . $hex . ';--ember-2:' . $mix(255, .3) . ';--acc-dark:' . $mix(255, .3) . ';--acc-light:' . $mix(0, .35) . ';--on-acc:' . self::onAccent($hex) . ';';
    }

    /** Google Fonts CSS URL for the chosen display + body families (each family needs its own weight list). */
    public static function fontsUrl(string $display, string $body): string
    {
        $spec = fn (string $f, string $role) => str_replace(' ', '+', $f) . match (true) {
            in_array($f, ['Instrument Serif', 'Fraunces', 'DM Serif Display'], true) => ':ital@0;1',
            default => ':wght@400;500;600;700;800',
        };
        return 'https://fonts.googleapis.com/css2?family=' . $spec($body, 'body') . '&family=' . $spec($display, 'display') . '&display=swap';
    }

    /** Split a video URL into something we can embed: YouTube / Vimeo iframe, or a direct file. */
    public static function video(?string $url): ?array
    {
        $url = trim((string) $url);
        if ($url === '') return null;
        if (preg_match('#(?:youtube\.com/watch\?v=|youtu\.be/|youtube\.com/embed/)([A-Za-z0-9_-]{11})#', $url, $m)) return ['kind' => 'iframe', 'src' => 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?autoplay=1&rel=0'];
        if (preg_match('#vimeo\.com/(?:video/)?(\d+)#', $url, $m)) return ['kind' => 'iframe', 'src' => 'https://player.vimeo.com/video/' . $m[1] . '?autoplay=1'];
        if (preg_match('#\.(mp4|webm)(\?.*)?$#i', $url) || !preg_match('#^https?://#', $url)) return ['kind' => 'file', 'src' => self::img($url)];
        return null;
    }

    /** Escape a headline and turn {word} into the gradient accent. */
    public static function accentTitle(?string $t): \Illuminate\Support\HtmlString
    {
        $h = preg_replace('/\{([^{}]+)\}/', '<span class="grad">$1</span>', e($t ?? ''));
        return new \Illuminate\Support\HtmlString($h);
    }

    /** Text colour (#fff / #0a0a0f) that stays readable on the given accent. */
    public static function onAccent(?string $hex): string
    {
        if (!$hex || !preg_match('/^#[0-9a-f]{6}$/i', $hex)) return '';
        [$r, $g, $b] = sscanf($hex, '#%02x%02x%02x');
        return (0.299 * $r + 0.587 * $g + 0.114 * $b) > 150 ? '#0a0a0f' : '#ffffff';
    }
}
