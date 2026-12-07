<?php

namespace App\Support;

/**
 * Deterministic generative placeholder art ("dummy images").
 * Same kind + seed always yields the same SVG, so it caches well and
 * every product keeps a stable key visual until a real photo is uploaded.
 */
class Art
{
    private const PALETTES = [
        ['#8B5CF6', '#22D3EE', '#B6F23A'],
        ['#3B82F6', '#F43F9D', '#FFC857'],
        ['#14B8A6', '#B6F23A', '#22D3EE'],
        ['#F43F9D', '#8B5CF6', '#22D3EE'],
        ['#FFC857', '#3B82F6', '#8B5CF6'],
        ['#22D3EE', '#8B5CF6', '#F43F9D'],
    ];

    public static function kindFor(?string $sectionSlug): string
    {
        return match (Scene3d::sectionKind($sectionSlug)) {
            'ai' => 'ai',
            'projection' => 'projection',
            'display', 'holo' => 'display',
            'interactive', 'vr', 'games' => 'interactive',
            default => 'other',
        };
    }

    /** Light theme art lives under the variant name with a "-light" suffix. */
    public static function url(string $kind, string $seed, string $variant = 'card', bool $light = false): string
    {
        $seed = trim(preg_replace('/[^A-Za-z0-9._~-]+/', '-', $seed), '-');
        return route('art', ['kind' => $kind, 'variant' => $variant . ($light ? '-light' : ''), 'seed' => $seed]);
    }

    /** Same art drawn for a light page: no black stage, dark ink on paper tones. */
    private static function lighten(string $svg): string
    {
        return strtr($svg, [
            '<stop offset="0" stop-color="#0d0d16"' => '<stop offset="0" stop-color="#0d0d16"',
            'stop-opacity=".30"/><stop offset=".55" stop-color="#0d0d16"/><stop offset="1" stop-color="#07070b"/>' => 'stop-opacity=".22"/><stop offset=".6" stop-color="#f4f3ee" stop-opacity="0"/><stop offset="1" stop-color="#f4f3ee" stop-opacity="0"/>',
            'stroke="#fff"' => 'stroke="#16161f"',
            '#12121c' => '#ffffff',
            '#1d1d2b' => '#e3e3ec',
            '#0d0d16' => '#e8e8f1',
            '#05050a' => '#f4f3ee',
            'fill="#fff"' => 'fill="#16161f"',
        ]);
    }

    public static function svg(string $kind, string $seed, string $variant = 'card'): string
    {
        $light = str_ends_with($variant, '-light');
        $variant = $light ? substr($variant, 0, -6) : $variant;
        $svg = self::draw($kind, $seed, $variant);
        return $light ? self::lighten($svg) : $svg;
    }

    private static function draw(string $kind, string $seed, string $variant): string
    {
        [$w, $h] = $variant === 'wide' ? [1600, 900] : ($variant === 'square' ? [800, 800] : [800, 520]);
        mt_srand(crc32($kind . '|' . $seed));
        $p = self::PALETTES[mt_rand(0, count(self::PALETTES) - 1)];
        [$c1, $c2, $c3] = $p;

        $scene = match ($kind) {
            'ai' => self::ai($w, $h, $p),
            'projection' => self::projection($w, $h, $p),
            'display' => self::display($w, $h, $p),
            'interactive' => self::interactive($w, $h, $p),
            default => self::cubes($w, $h, $p),
        };

        $gx = mt_rand(20, 80);
        $gy = mt_rand(20, 70);

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {$w} {$h}" width="{$w}" height="{$h}" preserveAspectRatio="xMidYMid slice">
<defs>
<radialGradient id="bg" cx="{$gx}%" cy="{$gy}%" r="85%"><stop offset="0" stop-color="{$c1}" stop-opacity=".30"/><stop offset=".55" stop-color="#0d0d16"/><stop offset="1" stop-color="#07070b"/></radialGradient>
<linearGradient id="holo" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="{$c1}"/><stop offset=".5" stop-color="{$c2}"/><stop offset="1" stop-color="{$c3}"/></linearGradient>
<linearGradient id="beam" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="{$c2}" stop-opacity=".85"/><stop offset="1" stop-color="{$c1}" stop-opacity="0"/></linearGradient>
<filter id="blur" x="-30%" y="-30%" width="160%" height="160%"><feGaussianBlur stdDeviation="22"/></filter>
<filter id="soft" x="-30%" y="-30%" width="160%" height="160%"><feGaussianBlur stdDeviation="6"/></filter>
<pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M40 0H0V40" fill="none" stroke="#fff" stroke-opacity=".045"/></pattern>
</defs>
<rect width="{$w}" height="{$h}" fill="url(#bg)"/>
<rect width="{$w}" height="{$h}" fill="url(#grid)"/>
{$scene}
<rect x="1" y="1" width="{$w}" height="{$h}" fill="none" stroke="url(#holo)" stroke-opacity=".28" stroke-width="2" transform="translate(-1 -1)"/>
</svg>
SVG;
    }

    private static function f(float $n): string
    {
        return rtrim(rtrim(number_format($n, 1, '.', ''), '0'), '.');
    }

    private static function ai(int $w, int $h, array $p): string
    {
        $layers = [4, 6, 7, 6, 3];
        $x0 = $w * .12;
        $x1 = $w * .88;
        $nodes = [];
        foreach ($layers as $li => $count) {
            $x = $x0 + ($x1 - $x0) * $li / (count($layers) - 1);
            for ($i = 0; $i < $count; $i++) {
                $y = $h * .16 + ($h * .68) * ($i + .5) / $count + mt_rand(-10, 10);
                $nodes[$li][] = [$x + mt_rand(-8, 8), $y];
            }
        }
        $out = '<g stroke-width="1.4" fill="none">';
        for ($li = 0; $li < count($layers) - 1; $li++) {
            foreach ($nodes[$li] as $a) {
                foreach ($nodes[$li + 1] as $b) {
                    if (mt_rand(0, 100) < 55) {
                        $col = $p[mt_rand(0, 2)];
                        $op = mt_rand(10, 45) / 100;
                        $out .= sprintf('<path d="M%s %sC%s %s %s %s %s %s" stroke="%s" stroke-opacity="%s"/>', self::f($a[0]), self::f($a[1]), self::f(($a[0] + $b[0]) / 2), self::f($a[1]), self::f(($a[0] + $b[0]) / 2), self::f($b[1]), self::f($b[0]), self::f($b[1]), $col, $op);
                    }
                }
            }
        }
        $out .= '</g>';
        $glow = '';
        $dots = '';
        foreach ($nodes as $li => $layer) {
            foreach ($layer as $n) {
                $hot = mt_rand(0, 100) < 28;
                $col = $p[mt_rand(0, 2)];
                if ($hot) {
                    $glow .= sprintf('<circle cx="%s" cy="%s" r="%d" fill="%s" opacity=".55"/>', self::f($n[0]), self::f($n[1]), mt_rand(18, 30), $col);
                }
                $dots .= sprintf('<circle cx="%s" cy="%s" r="%d" fill="%s"/>', self::f($n[0]), self::f($n[1]), $hot ? 7 : 4.5, $hot ? '#fff' : $col);
            }
        }
        $cx = $w * .5;
        $cy = $h * .5;
        $ring = sprintf('<circle cx="%s" cy="%s" r="%s" fill="none" stroke="url(#holo)" stroke-opacity=".35" stroke-dasharray="3 9" stroke-width="2"/><circle cx="%s" cy="%s" r="%s" fill="none" stroke="#fff" stroke-opacity=".08"/>', self::f($cx), self::f($cy), self::f($h * .34), self::f($cx), self::f($cy), self::f($h * .46));
        return $ring . $out . '<g filter="url(#blur)">' . $glow . '</g>' . $dots;
    }

    private static function projection(int $w, int $h, array $p): string
    {
        $bx = $w * .38;
        $bw = $w * .56;
        $by = $h * .12;
        $bh = $h * .76;
        $out = sprintf('<rect x="%s" y="%s" width="%s" height="%s" rx="6" fill="#12121c" stroke="#fff" stroke-opacity=".1"/>', self::f($bx), self::f($by), self::f($bw), self::f($bh));
        // beam
        $px = $w * .08;
        $py = $h * .86;
        $out .= sprintf('<polygon points="%s,%s %s,%s %s,%s" fill="url(#beam)" opacity=".55"/>', self::f($px), self::f($py), self::f($bx), self::f($by + 6), self::f($bx), self::f($by + $bh - 6));
        $out .= sprintf('<rect x="%s" y="%s" width="46" height="22" rx="5" fill="#fff" opacity=".9"/><circle cx="%s" cy="%s" r="6" fill="%s"/>', self::f($px - 23), self::f($py - 11), self::f($px + 12), self::f($py), $p[1]);
        // mapped windows
        $cols = 7;
        $rows = 6;
        $cw = ($bw - 40) / $cols;
        $rh = ($bh - 40) / $rows;
        $lit = '';
        for ($r = 0; $r < $rows; $r++) {
            for ($c = 0; $c < $cols; $c++) {
                $x = $bx + 20 + $c * $cw + 4;
                $y = $by + 20 + $r * $rh + 4;
                $wave = sin(($c + $r * .7) * .9 + mt_rand(0, 3));
                $on = $wave > -.2;
                $col = $p[($c + $r) % 3];
                $lit .= sprintf('<rect x="%s" y="%s" width="%s" height="%s" rx="3" fill="%s" opacity="%s"/>', self::f($x), self::f($y), self::f($cw - 8), self::f($rh - 8), $on ? $col : '#1d1d2b', $on ? self::f(.35 + .55 * (($wave + 1) / 2)) : 1);
            }
        }
        $out .= '<g filter="url(#soft)">' . $lit . '</g>' . $lit;
        $out .= sprintf('<ellipse cx="%s" cy="%s" rx="%s" ry="%s" fill="%s" opacity=".18" filter="url(#blur)"/>', self::f($bx + $bw / 2), self::f($by + $bh / 2), self::f($bw * .42), self::f($bh * .3), $p[0]);
        return $out;
    }

    private static function display(int $w, int $h, array $p): string
    {
        $cols = 4;
        $rows = 3;
        $gx = $w * .12;
        $gy = $h * .16;
        $cw = ($w * .76) / $cols;
        $rh = ($h * .68) / $rows;
        $out = '';
        $glow = '';
        for ($r = 0; $r < $rows; $r++) {
            for ($c = 0; $c < $cols; $c++) {
                $x = $gx + $c * $cw;
                $y = $gy + $r * $rh;
                $col = $p[($c * 2 + $r) % 3];
                $col2 = $p[($c + $r + 1) % 3];
                $id = "d{$r}{$c}";
                $out .= sprintf('<linearGradient id="%s" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="%s" stop-opacity="%s"/><stop offset="1" stop-color="%s" stop-opacity=".25"/></linearGradient>', $id, $col, self::f(mt_rand(40, 95) / 100), $col2);
                $out .= sprintf('<rect x="%s" y="%s" width="%s" height="%s" rx="4" fill="url(#%s)" stroke="#05050a" stroke-width="5"/>', self::f($x + 3), self::f($y + 3), self::f($cw - 6), self::f($rh - 6), $id);
                // content bars
                $bars = mt_rand(1, 3);
                for ($b = 0; $b < $bars; $b++) {
                    $out .= sprintf('<rect x="%s" y="%s" width="%s" height="7" rx="3" fill="#fff" opacity="%s"/>', self::f($x + 18), self::f($y + 20 + $b * 16), self::f(mt_rand(30, (int)($cw - 60))), self::f(mt_rand(25, 70) / 100));
                }
                if (mt_rand(0, 100) < 30) {
                    $glow .= sprintf('<rect x="%s" y="%s" width="%s" height="%s" fill="%s" opacity=".45"/>', self::f($x), self::f($y), self::f($cw), self::f($rh), $col);
                }
            }
        }
        return '<g filter="url(#blur)">' . $glow . '</g>' . $out;
    }

    private static function interactive(int $w, int $h, array $p): string
    {
        $cx = $w * (mt_rand(40, 60) / 100);
        $cy = $h * .62;
        $out = '';
        for ($i = 1; $i <= 7; $i++) {
            $rx = $i * $w * .062;
            $ry = $rx * .32;
            $out .= sprintf('<ellipse cx="%s" cy="%s" rx="%s" ry="%s" fill="none" stroke="%s" stroke-opacity="%s" stroke-width="%s"/>', self::f($cx), self::f($cy), self::f($rx), self::f($ry), $p[$i % 3], self::f(.7 - $i * .08), $i < 3 ? 3 : 1.6);
        }
        $out .= sprintf('<ellipse cx="%s" cy="%s" rx="%s" ry="%s" fill="%s" opacity=".35" filter="url(#blur)"/>', self::f($cx), self::f($cy), self::f($w * .14), self::f($h * .06), $p[0]);
        // light column + touch point
        $out .= sprintf('<rect x="%s" y="%s" width="4" height="%s" fill="url(#holo)" opacity=".75"/>', self::f($cx - 2), self::f($h * .1), self::f($cy - $h * .1));
        $out .= sprintf('<circle cx="%s" cy="%s" r="9" fill="#fff"/><circle cx="%s" cy="%s" r="22" fill="none" stroke="#fff" stroke-opacity=".5"/>', self::f($cx), self::f($cy), self::f($cx), self::f($cy));
        // particles
        for ($i = 0; $i < 46; $i++) {
            $out .= sprintf('<circle cx="%s" cy="%s" r="%s" fill="%s" opacity="%s"/>', self::f(mt_rand(0, $w)), self::f(mt_rand((int)($h * .08), (int)($h * .9))), self::f(mt_rand(10, 28) / 10), $p[mt_rand(0, 2)], self::f(mt_rand(25, 90) / 100));
        }
        return $out;
    }

    private static function cubes(int $w, int $h, array $p): string
    {
        $out = '';
        $s = $h * .13;
        $ox = $w * .5;
        $oy = $h * .5;
        $cubes = [[0, 0, 0], [1, 0, 0], [0, 1, 0], [0, 0, 1], [-1, 0, 0], [0, -1, 0], [1, 1, 0], [0, 1, 1]];
        $glow = '';
        foreach ($cubes as $i => [$a, $b, $c]) {
            $x = $ox + ($a - $b) * $s * .866 * 2 + mt_rand(-6, 6);
            $y = $oy + ($a + $b) * $s - $c * $s * 2;
            $col = $p[$i % 3];
            $k = $s;
            $top = sprintf('%s,%s %s,%s %s,%s %s,%s', self::f($x), self::f($y - $k), self::f($x + $k * .866), self::f($y - $k / 2), self::f($x), self::f($y), self::f($x - $k * .866), self::f($y - $k / 2));
            $left = sprintf('%s,%s %s,%s %s,%s %s,%s', self::f($x - $k * .866), self::f($y - $k / 2), self::f($x), self::f($y), self::f($x), self::f($y + $k), self::f($x - $k * .866), self::f($y + $k / 2));
            $right = sprintf('%s,%s %s,%s %s,%s %s,%s', self::f($x + $k * .866), self::f($y - $k / 2), self::f($x), self::f($y), self::f($x), self::f($y + $k), self::f($x + $k * .866), self::f($y + $k / 2));
            $out .= sprintf('<polygon points="%s" fill="%s" fill-opacity=".38" stroke="%s" stroke-width="1.6"/><polygon points="%s" fill="#0d0d16" fill-opacity=".8" stroke="%s" stroke-opacity=".7" stroke-width="1.4"/><polygon points="%s" fill="%s" fill-opacity=".12" stroke="%s" stroke-opacity=".7" stroke-width="1.4"/>', $top, $col, $col, $left, $col, $right, $col, $col);
            if ($i % 3 == 0) {
                $glow .= sprintf('<circle cx="%s" cy="%s" r="%d" fill="%s" opacity=".5"/>', self::f($x), self::f($y), mt_rand(30, 60), $col);
            }
        }
        for ($i = 0; $i < 38; $i++) {
            $out .= sprintf('<circle cx="%s" cy="%s" r="%s" fill="%s" opacity="%s"/>', self::f(mt_rand(0, $w)), self::f(mt_rand(0, $h)), self::f(mt_rand(8, 24) / 10), $p[mt_rand(0, 2)], self::f(mt_rand(20, 80) / 100));
        }
        return '<g filter="url(#blur)">' . $glow . '</g>' . $out;
    }
}
