<?php

namespace App\Support\Cms;

use App\Support\Cms;
use App\Support\Icon;

/** Coerces CMS form payloads to the shape their field specs declare. Anything else is dropped. */
class Sanitizer
{
    public static function fields(array $specs, mixed $in, int $depth = 0): array
    {
        $in = is_array($in) ? $in : [];
        $out = [];
        foreach ($specs as $f) {
            $out[$f['k']] = self::value($f, $in[$f['k']] ?? null, $depth);
        }
        return $out;
    }

    public static function value(array $f, mixed $v, int $depth = 0): mixed
    {
        switch ($f['t']) {
            case 'text':
                return self::str($v, 300);
            case 'textarea':
                return self::str($v, 4000, true);
            case 'html':
                return Cms::clean(is_string($v) ? mb_substr($v, 0, 40000) : '');
            case 'url':
                $u = self::str($v, 500);
                return ($u === '' || preg_match('#^(https?://|/|\#|mailto:)#i', $u)) ? $u : '';
            case 'number':
                return is_numeric($v) ? $v + 0 : 0;
            case 'select':
                return array_key_exists((string) $v, $f['o'] ?? []) ? (string) $v : (string) array_key_first($f['o'] ?? ['' => '']);
            case 'toggle':
                return filter_var($v, FILTER_VALIDATE_BOOLEAN);
            case 'color':
                return is_string($v) && preg_match('/^#[0-9a-f]{6}$/i', $v) ? strtolower($v) : '';
            case 'icon':
                return is_string($v) && in_array($v, Icon::names(), true) ? $v : 'grid';
            case 'media':
                $m = self::str($v, 500);
                return preg_match('#^(https?://[^\s]+|/[^\s]*|[A-Za-z0-9_\-./]+)$#', $m) && !str_contains($m, '..') ? $m : '';
            case 'lines':
                $a = is_array($v) ? $v : (is_string($v) ? preg_split('/\r?\n/', $v) : []);
                return array_slice(array_values(array_filter(array_map(fn ($s) => self::str($s, 300), $a), fn ($s) => $s !== '')), 0, 60);
            case 'products':
                return array_slice(array_values(array_filter(array_map(fn ($s) => is_string($s) && preg_match('/^[a-z0-9\-]+$/', $s) ? $s : null, (array) $v))), 0, 40);
            case 'ref':
                return self::str($v, 200);
            case 'list':
                if ($depth > 4) return [];
                $sub = $f['f'] === '@nav' ? Schemas::navItem() : $f['f'];
                $rows = [];
                foreach (array_slice(array_values(is_array($v) ? $v : []), 0, $f['max'] ?? 80) as $row) {
                    $rows[] = self::fields($sub, $row, $depth + 1);
                }
                return $rows;
            case 'group':
                return self::fields($f['f'], $v, $depth + 1);
            case 'blocks':
                return self::blocks($f, $v);
        }
        return null;
    }

    private static function str(mixed $v, int $max, bool $multiline = false): string
    {
        if (!is_scalar($v)) return '';
        $s = (string) $v;
        $s = $multiline ? preg_replace('/[^\P{C}\n\r\t]/u', '', $s) : preg_replace('/\p{C}+/u', ' ', $s);
        return trim(mb_substr((string) $s, 0, $max));
    }

    private static function blocks(array $f, mixed $v): array
    {
        $on = $f['on'] ?? 'enabled';
        $out = [];
        foreach (array_slice(array_values(is_array($v) ? $v : []), 0, 60) as $b) {
            $type = $b['type'] ?? '';
            if (!isset($f['types'][$type])) continue;
            $row = [
                'id' => is_string($b['id'] ?? null) && preg_match('/^[a-z0-9\-]{2,24}$/', $b['id']) ? $b['id'] : 'b' . substr(md5(uniqid('', true)), 0, 6),
                'type' => $type,
                $on => filter_var($b[$on] ?? true, FILTER_VALIDATE_BOOLEAN),
                'placeholder' => filter_var($b['placeholder'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ];
            $out[] = $row + self::fields(array_merge($f['common'] ?? [], $f['types'][$type]['fields']), $b);
        }
        return $out;
    }
}
