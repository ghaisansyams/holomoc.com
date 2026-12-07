<?php

namespace App\Support;

/**
 * Isometric 3D key visuals for section and category banners.
 * Drawn as inline SVG whose faces take their colour from CSS (`--c` per shape, theme tokens for the rest),
 * so the same scene reads correctly in dark and light mode without a second asset.
 */
class Scene3d
{
    private const K = 0.866;
    private const VIOLET = '#8b5cf6';
    private const BLUE = '#3b82f6';
    private const CYAN = '#22d3ee';

    private float $s = 30;
    private float $ox = 260;
    private float $oy = 80;

    /** Categories that have a scene of their own; every other category shows its section's scene. */
    private const CATEGORY_SCENES = [
        'av-performance' => 'stage',
        'interactive-visual-arts' => 'art',
    ];

    /**
     * Scene for a section, read from the words in its slug so renamed or new sections still get a fitting
     * visual (production uses slugs like "projection", "holographic-display", "games-activation", "vr-ar-xr-mr").
     */
    public static function sectionKind(?string $slug): string
    {
        $words = preg_split('/[^a-z0-9]+/', strtolower((string) $slug), -1, PREG_SPLIT_NO_EMPTY);
        $has = fn (string ...$w) => (bool) array_intersect($w, $words);

        return match (true) {
            $has('ai', 'agent', 'agents') => 'ai',
            $has('holo', 'holographic', 'hologram', 'holobox') => 'holo',
            $has('vr', 'ar', 'xr', 'mr', 'virtual', 'reality', 'metaverse') => 'vr',
            $has('game', 'games', 'gaming', 'activation', 'arcade', 'simulation', 'simulator') => 'games',
            $has('projection', 'mapping', 'projector') => 'projection',
            $has('display', 'displays', 'signage', 'content', 'video', 'screen', 'led') => 'display',
            $has('interactive', 'media', 'installation') => 'interactive',
            default => 'other',
        };
    }

    public static function kindFor(string $sectionKind, ?string $categorySlug = null): string
    {
        return self::CATEGORY_SCENES[$categorySlug] ?? $sectionKind;
    }

    public static function render(string $kind): string
    {
        $scene = new self();
        $body = match ($kind) {
            'ai' => $scene->ai(),
            'projection' => $scene->projection(),
            'display' => $scene->display(),
            'interactive' => $scene->interactive(),
            'stage' => $scene->stage(),
            'art' => $scene->art(),
            'holo' => $scene->holo(),
            'vr' => $scene->vr(),
            'games' => $scene->games(),
            default => $scene->blocks(),
        };

        $box = match ($kind) {
            'stage' => '77 13 379 346',
            'art' => '77 10 370 324',
            'holo' => '77 82 370 252',
            'vr' => '77 24 370 310',
            'games' => '77 7 370 327',
            'ai' => '70 23 380 320',
            'projection' => '16 24 408 312',
            'display' => '174 2 297 299',
            'interactive' => '77 7 370 327',
            default => '68 8 384 288',
        };

        return '<svg class="s3 s3-' . $kind . '" viewBox="' . $box . '" role="presentation" aria-hidden="true" focusable="false">' . $body . '</svg>';
    }

    /** @return array{0: float, 1: float} */
    private function p(float $a, float $b, float $c): array
    {
        return [$this->ox + ($a - $b) * self::K * $this->s, $this->oy + ($a + $b) * 0.5 * $this->s - $c * $this->s];
    }

    private function pts(array $points): string
    {
        return implode(' ', array_map(fn ($q) => round($q[0], 1) . ',' . round($q[1], 1), $points));
    }

    private function poly(array $points, string $class, string $style = ''): string
    {
        return '<polygon class="' . $class . '" points="' . $this->pts($points) . '"' . ($style ? ' style="' . $style . '"' : '') . '/>';
    }

    /** One solid box: top, left face (front, b side) and right face (front, a side). */
    private function box(float $a, float $b, float $c, float $w, float $d, float $h, string $col, string $extra = ''): string
    {
        $style = '--c:' . $col;
        $top = [$this->p($a, $b, $c + $h), $this->p($a + $w, $b, $c + $h), $this->p($a + $w, $b + $d, $c + $h), $this->p($a, $b + $d, $c + $h)];
        $left = [$this->p($a, $b + $d, $c + $h), $this->p($a + $w, $b + $d, $c + $h), $this->p($a + $w, $b + $d, $c), $this->p($a, $b + $d, $c)];
        $right = [$this->p($a + $w, $b, $c + $h), $this->p($a + $w, $b + $d, $c + $h), $this->p($a + $w, $b + $d, $c), $this->p($a + $w, $b, $c)];

        return '<g class="bx ' . $extra . '">' . $this->poly($left, 'fl', $style) . $this->poly($right, 'fr', $style) . $this->poly($top, 'ft', $style) . '</g>';
    }

    /** A grid of cells on the right face (a fixed) or left face (b fixed). */
    private function cells(string $face, float $fixed, float $u0, float $u1, float $c0, float $c1, int $nu, int $nv, int $seed = 0): string
    {
        $out = '';
        $cols = [self::VIOLET, self::BLUE, self::CYAN];
        $du = ($u1 - $u0) / $nu;
        $dv = ($c1 - $c0) / $nv;
        $g = .1;
        for ($i = 0; $i < $nu; $i++) {
            for ($j = 0; $j < $nv; $j++) {
                $ua = $u0 + $i * $du + $du * $g;
                $ub = $u0 + ($i + 1) * $du - $du * $g;
                $va = $c0 + $j * $dv + $dv * $g;
                $vb = $c0 + ($j + 1) * $dv - $dv * $g;
                $q = $face === 'R'
                    ? [$this->p($fixed, $ua, $vb), $this->p($fixed, $ub, $vb), $this->p($fixed, $ub, $va), $this->p($fixed, $ua, $va)]
                    : [$this->p($ua, $fixed, $vb), $this->p($ub, $fixed, $vb), $this->p($ub, $fixed, $va), $this->p($ua, $fixed, $va)];
                $h = ($i * 7 + $j * 5 + $seed) % 9;
                $lit = $h % 3 !== 0;
                $out .= $this->poly($q, 'cell' . ($lit ? ' lit' : ''), '--c:' . $cols[($i + $j * 2 + $seed) % 3] . ';--d:' . (($h % 6) * .45) . 's');
            }
        }

        return $out;
    }

    private function ground(float $a, float $b, float $w, float $d): string
    {
        return $this->box($a, $b, -.2, $w, $d, .2, self::BLUE, 'ground');
    }

    /** Interactive media: a corner installation room, projected walls, a floor that ripples around the visitor, and the sensor that sees them. */
    private function interactive(): string
    {
        $this->s = 24;
        $this->ox = 262;
        $this->oy = 118;
        $out = '<defs><linearGradient id="s3cone" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#22d3ee" stop-opacity=".45"/><stop offset="1" stop-color="#22d3ee" stop-opacity="0"/></linearGradient></defs>';
        $out .= $this->box(0, 0, -.2, 8.4, 8.4, .2, self::BLUE, 'ground');
        $out .= $this->box(0, 0, 0, .22, 8.4, 4.2, self::VIOLET, 'wallp');
        $out .= $this->box(0, 0, 0, 8.4, .22, 4.2, self::BLUE, 'wallp');

        // projected waves on the right hand wall (a fixed), reacting colours
        foreach ([self::VIOLET, self::BLUE, self::CYAN, self::VIOLET, self::CYAN] as $k => $col) {
            $pts = [];
            for ($u = .4; $u <= 8.1; $u += .25) {
                $pts[] = $this->p(.23, $u, 1.0 + $k * .58 + sin($u * 1.25 + $k * .8) * .32);
            }
            $out .= '<polyline class="wave" points="' . $this->pts($pts) . '" style="--c:' . $col . ';--d:' . ($k * .4) . 's"/>';
        }
        // particle field on the left hand wall (b fixed), denser near the visitor's side
        for ($i = 0; $i < 46; $i++) {
            $u = .5 + (($i * 37) % 75) / 10;
            $v = .5 + (($i * 53) % 33) / 10;
            [$x, $y] = $this->p($u, .23, $v);
            $out .= '<circle class="spark" cx="' . round($x, 1) . '" cy="' . round($y, 1) . '" r="' . (1.2 + ($i % 3) * .6) . '" style="--d:' . (($i % 9) * .3) . 's"/>';
        }

        // floor tiles light up around the visitor
        $pa = 5.2;
        $pb = 4.6;
        for ($a = 0; $a < 8; $a++) {
            for ($b = 0; $b < 8; $b++) {
                $d = hypot($a + .5 - $pa, $b + .5 - $pb);
                if ($d > 3.2) continue;
                $q = [$this->p($a + .08, $b + .08, .01), $this->p($a + .92, $b + .08, .01), $this->p($a + .92, $b + .92, .01), $this->p($a + .08, $b + .92, .01)];
                $col = $d < 1.2 ? self::CYAN : ($d < 2.2 ? self::BLUE : self::VIOLET);
                $out .= $this->poly($q, 'tile', '--c:' . $col . ';--o:' . round(1 - $d / 3.4, 2) . ';--d:' . round($d * .35, 2) . 's');
            }
        }
        [$fx, $fy] = $this->p($pa, $pb, .02);
        foreach ([0, 1.1, 2.2] as $d) {
            $out .= '<ellipse class="ring" cx="' . round($fx, 1) . '" cy="' . round($fy, 1) . '" rx="' . round(1.2247 * 1.2 * $this->s, 1) . '" ry="' . round(.7071 * 1.2 * $this->s, 1) . '" style="--d:' . $d . 's"/>';
        }

        // ceiling sensor and its field of view on the visitor
        [$sx, $sy] = $this->p(.9, .9, 4.6);
        $cone = [[$sx, $sy], $this->p($pa - 1.2, $pb + .4, .02), $this->p($pa + .6, $pb - 1.2, .02)];
        $out .= '<polygon class="cone-fov" points="' . $this->pts($cone) . '" fill="url(#s3cone)"/>';
        $out .= $this->box(.6, .6, 4.35, .6, .6, .4, self::CYAN, 'sensor');
        $out .= '<circle class="lamp" cx="' . round($sx + 5, 1) . '" cy="' . round($sy + 6, 1) . '" r="2.6"/>';

        // the visitor, arm raised toward the wall
        $out .= $this->person($pa, $pb, true);

        return $out;
    }

    /** Interactive visual arts: a small gallery with generative canvases and a hologram sculpture on a plinth. */
    private function art(): string
    {
        $this->s = 24;
        $this->ox = 262;
        $this->oy = 118;
        $out = $this->box(0, 0, -.2, 8.4, 8.4, .2, self::BLUE, 'ground');
        $out .= $this->box(0, 0, 0, .22, 8.4, 4, self::VIOLET, 'wallp');
        $out .= $this->box(0, 0, 0, 8.4, .22, 4, self::BLUE, 'wallp');

        // two framed canvases on the right hand wall: flowing generative lines
        foreach ([[.8, 3.6, 0], [4.6, 7.6, 1]] as [$u0, $u1, $seed]) {
            $frame = [$this->p(.24, $u0, 3.3), $this->p(.24, $u1, 3.3), $this->p(.24, $u1, 1.1), $this->p(.24, $u0, 1.1)];
            $out .= $this->poly($frame, 'canvas');
            for ($k = 0; $k < 7; $k++) {
                $pts = [];
                for ($u = $u0 + .15; $u <= $u1 - .15; $u += .12) {
                    $t = ($u - $u0) / ($u1 - $u0);
                    $pts[] = $this->p(.25, $u, 1.35 + $k * .27 + sin($t * 6.2 + $k * .55 + $seed * 2) * .22 * (1 - abs($t - .5)));
                }
                $out .= '<polyline class="wave thin" points="' . $this->pts($pts) . '" style="--c:' . [self::VIOLET, self::BLUE, self::CYAN][($k + $seed) % 3] . ';--d:' . ($k * .3) . 's"/>';
            }
        }
        // one large canvas on the left hand wall: concentric circles drawn on the wall plane
        $frame = [$this->p(1.2, .24, 3.5), $this->p(5.4, .24, 3.5), $this->p(5.4, .24, .9), $this->p(1.2, .24, .9)];
        $out .= $this->poly($frame, 'canvas');
        foreach ([1.15, .9, .65, .4] as $k => $r) {
            $pts = [];
            for ($t = 0; $t <= 6.3; $t += .2) {
                $pts[] = $this->p(3.3 + cos($t) * $r * 1.5, .25, 2.2 + sin($t) * $r);
            }
            $out .= '<polygon class="orb" points="' . $this->pts($pts) . '" style="--c:' . [self::VIOLET, self::BLUE, self::CYAN, self::CYAN][$k] . ';--d:' . ($k * .5) . 's"/>';
        }

        // plinth with a floating hologram (an octahedron) and an orbit ring
        $out .= $this->box(4.2, 4.2, 0, 1.2, 1.2, 1.1, self::VIOLET, 'plinth');
        $c = [4.8, 4.8, 2.55];
        $r = .75;
        $top = $this->p($c[0], $c[1], $c[2] + 1.05);
        $bot = $this->p($c[0], $c[1], $c[2] - 1.05);
        $e1 = $this->p($c[0] - $r, $c[1], $c[2]);
        $e2 = $this->p($c[0], $c[1] - $r, $c[2]);
        $e3 = $this->p($c[0] + $r, $c[1], $c[2]);
        $e4 = $this->p($c[0], $c[1] + $r, $c[2]);
        $holo = '';
        foreach ([[$top, $e4, $e3, self::CYAN, .78], [$top, $e3, $e2, self::BLUE, .62], [$bot, $e4, $e3, self::VIOLET, .7], [$bot, $e3, $e2, self::VIOLET, .5], [$top, $e1, $e4, self::BLUE, .7], [$bot, $e1, $e4, self::VIOLET, .55]] as [$x1, $x2, $x3, $col, $o]) {
            $holo .= '<polygon class="facet" points="' . $this->pts([$x1, $x2, $x3]) . '" style="--c:' . $col . ';--o:' . $o . '"/>';
        }
        [$cx, $cy] = $this->p($c[0], $c[1], $c[2]);
        $out .= '<ellipse class="halo2" cx="' . round($cx, 1) . '" cy="' . round($cy, 1) . '" rx="40" ry="40"/>';
        $out .= '<g class="lyr" style="--d:0s">' . $holo . '<ellipse class="orbit" cx="' . round($cx, 1) . '" cy="' . round($cy, 1) . '" rx="' . round(1.2247 * 1.25 * $this->s, 1) . '" ry="' . round(.7071 * 1.25 * $this->s, 1) . '"/></g>';
        [$px, $py] = $this->p($c[0], $c[1], 1.12);
        $out .= '<ellipse class="halo" cx="' . round($px, 1) . '" cy="' . round($py, 1) . '" rx="18" ry="10"/>';
        for ($i = 0; $i < 14; $i++) {
            $out .= '<circle class="spark" cx="' . round($cx + (($i * 41) % 110) - 55, 1) . '" cy="' . round($cy + (($i * 29) % 90) - 55, 1) . '" r="' . (1.2 + ($i % 3) * .5) . '" style="--d:' . ($i * .3) . 's"/>';
        }

        // a visitor looking at the work
        $out .= $this->person(6.9, 2.6, false);

        return $out;
    }

    /** Holographic display: a holobox with a figure floating inside and a hologram fan beside it. */
    private function holo(): string
    {
        $this->s = 24;
        $this->ox = 262;
        $this->oy = 118;
        $out = $this->box(0, 0, -.2, 8.4, 8.4, .2, self::BLUE, 'ground');

        // hologram fan on a stand, behind and to the left
        $out .= $this->box(1.15, 5.95, 0, .2, .2, 2.7, self::VIOLET, 'truss');
        [$fx, $fy] = $this->p(1.25, 6.05, 3.55);
        $disc = [];
        for ($t = 0; $t <= 6.3; $t += .2) {
            $disc[] = $this->p(1.25 + cos($t) * 1.05, 6.05, 3.55 + sin($t) * 1.05);
        }
        $out .= '<polygon class="fan" points="' . $this->pts($disc) . '"/>';
        foreach ([0, 1] as $set) {
            $blades = '';
            for ($k = 0; $k < 3; $k++) {
                $t = $k * 2.094 + $set * 1.047;
                [$bx, $by] = $this->p(1.25 + cos($t) * .98, 6.05, 3.55 + sin($t) * .98);
                $blades .= '<line x1="' . round($fx, 1) . '" y1="' . round($fy, 1) . '" x2="' . round($bx, 1) . '" y2="' . round($by, 1) . '"/>';
            }
            $out .= '<g class="blade" style="--d:' . ($set * .35) . 's">' . $blades . '</g>';
        }
        $out .= '<circle class="halo" cx="' . round($fx, 1) . '" cy="' . round($fy, 1) . '" r="16"/><circle class="core" cx="' . round($fx, 1) . '" cy="' . round($fy, 1) . '" r="4"/>';

        // holobox: plinth, the figure, then the glass case around it
        [$rx, $ry] = $this->p(4.2, 4.2, .02);
        $out .= '<ellipse class="ring" cx="' . round($rx, 1) . '" cy="' . round($ry, 1) . '" rx="' . round(1.2247 * 1.9 * $this->s, 1) . '" ry="' . round(.7071 * 1.9 * $this->s, 1) . '" style="--d:0s"/>';
        $out .= $this->box(3.0, 3.0, 0, 2.4, 2.4, .55, self::VIOLET, 'plinth');
        $out .= '<g class="holo-in">' . $this->box(4.0, 4.0, .75, .42, .42, 1.55, self::CYAN, 'holofig');
        [$hx, $hy] = $this->p(4.21, 4.21, 2.62);
        $out .= '<circle class="holohead" cx="' . round($hx, 1) . '" cy="' . round($hy, 1) . '" r="7"/>';
        [$sx, $sy] = $this->p(4.0, 4.2, 2.05);
        [$tx, $ty] = $this->p(4.9, 3.6, 2.45);
        $out .= '<line class="holoarm" x1="' . round($sx, 1) . '" y1="' . round($sy, 1) . '" x2="' . round($tx, 1) . '" y2="' . round($ty, 1) . '"/></g>';
        $out .= $this->box(3.1, 3.1, .55, 2.2, 2.2, 3.5, self::CYAN, 'glass');
        for ($c = .85; $c < 3.9; $c += .38) {
            [$x1, $y1] = $this->p(5.31, 3.25, $c);
            [$x2, $y2] = $this->p(5.31, 5.15, $c);
            $out .= '<line class="scan" x1="' . round($x1, 1) . '" y1="' . round($y1, 1) . '" x2="' . round($x2, 1) . '" y2="' . round($y2, 1) . '" style="--d:' . round($c * .4, 2) . 's"/>';
        }
        for ($i = 0; $i < 16; $i++) {
            [$x, $y] = $this->p(3.3 + (($i * 37) % 19) / 10, 3.3 + (($i * 53) % 19) / 10, .9 + (($i * 29) % 30) / 10);
            $out .= '<circle class="spark" cx="' . round($x, 1) . '" cy="' . round($y, 1) . '" r="' . (1.1 + ($i % 3) * .5) . '" style="--d:' . ($i * .25) . 's"/>';
        }

        return $out;
    }

    /** VR, AR, XR, MR: a player in a headset on a tracked play area, tracking stations, virtual objects around them. */
    private function vr(): string
    {
        $this->s = 24;
        $this->ox = 262;
        $this->oy = 118;
        $out = $this->box(0, 0, -.2, 8.4, 8.4, .2, self::BLUE, 'ground');

        // play area mat with its grid
        $mat = [$this->p(1.4, 1.4, .01), $this->p(7, 1.4, .01), $this->p(7, 7, .01), $this->p(1.4, 7, .01)];
        $out .= $this->poly($mat, 'mat');
        for ($k = 1; $k < 7; $k++) {
            $u = 1.4 + $k * .8;
            [$x1, $y1] = $this->p($u, 1.4, .01);
            [$x2, $y2] = $this->p($u, 7, .01);
            [$x3, $y3] = $this->p(1.4, $u, .01);
            [$x4, $y4] = $this->p(7, $u, .01);
            $out .= '<line class="grid" x1="' . round($x1, 1) . '" y1="' . round($y1, 1) . '" x2="' . round($x2, 1) . '" y2="' . round($y2, 1) . '"/>';
            $out .= '<line class="grid" x1="' . round($x3, 1) . '" y1="' . round($y3, 1) . '" x2="' . round($x4, 1) . '" y2="' . round($y4, 1) . '"/>';
        }

        // tracking stations on poles, sweeping the play area
        [$cx, $cy] = $this->p(4.2, 4.2, .02);
        foreach ([[.6, .6], [.6, 7.4], [7.4, .6]] as $i => [$a, $b]) {
            $out .= $this->box($a - .1, $b - .1, 0, .2, .2, 3.6, self::VIOLET, 'truss');
            $out .= $this->box($a - .22, $b - .22, 3.6, .44, .44, .3, self::CYAN, 'sensor');
            [$sx, $sy] = $this->p($a, $b, 3.7);
            $out .= '<polygon class="sweep" points="' . $this->pts([[$sx, $sy], [$cx - 46, $cy], [$cx + 46, $cy]]) . '" style="--d:' . ($i * .8) . 's"/>';
        }

        // a virtual cube and a planet floating in the room
        $out .= '<g class="lyr" style="--d:.4s">' . $this->box(5.6, 1.7, 2.0, .95, .95, .95, self::CYAN, 'wire') . '</g>';
        [$px, $py] = $this->p(1.9, 5.4, 3.0);
        $out .= '<g class="lyr" style="--d:1.2s"><circle class="planet" cx="' . round($px, 1) . '" cy="' . round($py, 1) . '" r="17"/><ellipse class="orbit" cx="' . round($px, 1) . '" cy="' . round($py, 1) . '" rx="30" ry="9"/></g>';

        // the player: headset visor and two controllers
        $a = 4.2;
        $b = 4.2;
        $out .= $this->person($a, $b, false);
        $visor = [$this->p($a + .26, $b - .2, 1.94), $this->p($a + .26, $b + .2, 1.94), $this->p($a + .26, $b + .2, 1.74), $this->p($a + .26, $b - .2, 1.74)];
        $out .= $this->poly($visor, 'visor');
        foreach ([[[$a, $b - .22, 1.4], [$a + .8, $b - .75, 1.7]], [[$a, $b + .22, 1.4], [$a + .75, $b + .7, 1.3]]] as [$from, $to]) {
            [$x1, $y1] = $this->p(...$from);
            [$x2, $y2] = $this->p(...$to);
            $out .= '<line class="arm" x1="' . round($x1, 1) . '" y1="' . round($y1, 1) . '" x2="' . round($x2, 1) . '" y2="' . round($y2, 1) . '"/><circle class="touch" cx="' . round($x2, 1) . '" cy="' . round($y2, 1) . '" r="3.2"/>';
        }
        for ($i = 0; $i < 14; $i++) {
            [$x, $y] = $this->p(1.6 + (($i * 41) % 55) / 10, 1.6 + (($i * 23) % 55) / 10, 1.5 + (($i * 31) % 25) / 10);
            $out .= '<circle class="spark" cx="' . round($x, 1) . '" cy="' . round($y, 1) . '" r="' . (1.1 + ($i % 3) * .5) . '" style="--d:' . ($i * .3) . 's"/>';
        }

        return $out;
    }

    /** Games and activation: a branded game wall, a button podium with a player, a live scoreboard and prizes. */
    private function games(): string
    {
        $this->s = 24;
        $this->ox = 262;
        $this->oy = 118;
        $out = $this->box(0, 0, -.2, 8.4, 8.4, .2, self::BLUE, 'ground');
        $out .= $this->box(0, 0, 0, .22, 8.4, 4.2, self::VIOLET, 'wallp');
        $out .= $this->box(0, 0, 0, 8.4, .22, 4.2, self::BLUE, 'wallp');

        // game screen on the left hand wall: platforms, coins and a pixel hero
        $f = fn ($u0, $u1, $v0, $v1) => [$this->p(.24, $u0, $v1), $this->p(.24, $u1, $v1), $this->p(.24, $u1, $v0), $this->p(.24, $u0, $v0)];
        $out .= $this->poly($f(.8, 7.6, .9, 3.9), 'canvas');
        foreach ([[1.2, 3.0, 1.3], [3.6, 5.2, 2.1], [5.6, 7.2, 1.6], [2.2, 3.4, 2.9]] as $i => [$u0, $u1, $v]) {
            $out .= $this->poly($f($u0, $u1, $v - .16, $v), 'plat', '--c:' . [self::VIOLET, self::BLUE, self::CYAN, self::VIOLET][$i]);
            [$x, $y] = $this->p(.25, ($u0 + $u1) / 2, $v + .38);
            $out .= '<circle class="coin" cx="' . round($x, 1) . '" cy="' . round($y, 1) . '" r="3.6" style="--d:' . ($i * .4) . 's"/>';
        }
        $out .= '<g class="hop">';
        foreach ([[0, 0], [1, 0], [0, 1], [1, 1], [0, 2], [1, 2], [-1, 1], [2, 1]] as [$du, $dv]) {
            $u = 4.0 + $du * .16;
            $v = 2.3 + $dv * .16;
            $out .= $this->poly($f($u, $u + .15, $v, $v + .15), 'pix');
        }
        $out .= '</g>';

        // scoreboard on the right hand wall
        $out .= $this->cells('L', .24, 1.0, 7.4, 2.6, 3.9, 10, 2, 1);

        // LED floor around the podium
        for ($a = 3; $a < 8; $a++) {
            for ($b = 2; $b < 7; $b++) {
                $d = hypot($a + .5 - 5.1, $b + .5 - 4.3);
                if ($d > 2.6) continue;
                $q = [$this->p($a + .08, $b + .08, .01), $this->p($a + .92, $b + .08, .01), $this->p($a + .92, $b + .92, .01), $this->p($a + .08, $b + .92, .01)];
                $out .= $this->poly($q, 'tile', '--c:' . ($d < 1.2 ? self::CYAN : self::VIOLET) . ';--o:' . round(1 - $d / 2.8, 2) . ';--d:' . round($d * .3, 2) . 's');
            }
        }

        // prizes stacked at the back
        $out .= $this->box(6.4, .9, 0, .8, .8, .8, self::CYAN, 'gift');
        $out .= $this->box(6.55, 1.05, .8, .5, .5, .5, self::VIOLET, 'gift');
        $out .= $this->box(7.3, 1.1, 0, .6, .6, .6, self::BLUE, 'gift');

        // button podium and the player hitting it
        $out .= $this->box(4.5, 3.6, 0, 1.1, 1.4, 1.15, self::VIOLET, 'plinth');
        foreach ([[5.05, 3.95, self::CYAN], [5.05, 4.65, self::BLUE]] as $i => [$a, $b, $col]) {
            [$x, $y] = $this->p($a, $b, 1.15);
            $out .= '<ellipse class="press" cx="' . round($x, 1) . '" cy="' . round($y - 2, 1) . '" rx="9" ry="5.2" style="--c:' . $col . ';--d:' . ($i * .5) . 's"/>';
        }
        $out .= $this->person(6.6, 4.3, true);
        for ($i = 0; $i < 16; $i++) {
            [$x, $y] = $this->p(3.2 + (($i * 37) % 40) / 10, 2.2 + (($i * 53) % 40) / 10, 2.2 + (($i * 29) % 20) / 10);
            $out .= '<rect class="confetti" x="' . round($x, 1) . '" y="' . round($y, 1) . '" width="3" height="6" style="--c:' . [self::VIOLET, self::BLUE, self::CYAN][$i % 3] . ';--d:' . ($i * .2) . 's"/>';
        }

        return $out;
    }

    /** A simple standing figure: legs and torso as one block, a head, optionally an arm reaching toward the wall. */
    private function person(float $a, float $b, bool $reach): string
    {
        $out = $this->box($a - .24, $b - .24, 0, .48, .48, 1.5, self::BLUE, 'fig');
        [$hx, $hy] = $this->p($a, $b, 1.82);
        if ($reach) {
            [$sx, $sy] = $this->p($a - .2, $b, 1.4);
            [$tx, $ty] = $this->p($a - 1.2, $b - .3, 2.1);
            $out .= '<line class="arm" x1="' . round($sx, 1) . '" y1="' . round($sy, 1) . '" x2="' . round($tx, 1) . '" y2="' . round($ty, 1) . '"/>';
            $out .= '<circle class="touch" cx="' . round($tx, 1) . '" cy="' . round($ty, 1) . '" r="3"/>';
        }
        $out .= '<circle class="head2" cx="' . round($hx, 1) . '" cy="' . round($hy, 1) . '" r="6.6"/>';

        return $out;
    }

    private function ai(): string
    {
        $this->s = 26;
        $this->ox = 260;
        $this->oy = 120;
        $out = $this->box(0, 0, -.2, 8, 8, .2, self::BLUE, 'ground');

        // circuit traces on the board, with data pulses running along them
        $traces = [
            [[2.6, 3.4], [1.4, 3.4], [1.4, .5]],
            [[3.6, 2.6], [3.6, .4]],
            [[4.8, 2.6], [4.8, 1.4], [7.6, 1.4]],
            [[5.4, 4.5], [7.6, 4.5]],
            [[3.3, 5.4], [3.3, 6.6], [1.1, 6.6], [1.1, 7.6]],
            [[4.6, 5.4], [4.6, 7.6]],
        ];
        foreach ($traces as $i => $path) {
            $d = '';
            foreach ($path as $j => [$ta, $tb]) {
                [$x, $y] = $this->p($ta, $tb, 0);
                $d .= ($j ? 'L' : 'M') . round($x, 1) . ' ' . round($y, 1);
            }
            $out .= '<path class="trace" d="' . $d . '"/><path class="flow" d="' . $d . '" style="--d:' . ($i * .45) . 's"/>';
            [$ea, $eb] = $path[count($path) - 1];
            [$x, $y] = $this->p($ea, $eb, 0);
            $out .= '<circle class="pad" cx="' . round($x, 1) . '" cy="' . round($y, 1) . '" r="3.2"/>';
        }

        // the panel behind the chip floats first
        $out .= $this->agent(.6, .9, 2.5, 'R', self::CYAN, 0);

        // AI chip with pins and a glowing die
        $out .= $this->box(2.6, 2.6, 0, 2.8, 2.8, .42, self::VIOLET, 'chip');
        for ($k = 0; $k < 5; $k++) {
            $out .= $this->box(5.4, 2.85 + $k * .5, .1, .26, .16, .16, self::BLUE, 'pin');
        }
        for ($k = 0; $k < 5; $k++) {
            $out .= $this->box(2.85 + $k * .5, 5.4, .1, .16, .26, .16, self::BLUE, 'pin');
        }
        $out .= $this->box(3.3, 3.3, .42, 1.4, 1.4, .22, self::CYAN, 'lit');
        [$cx, $cy] = $this->p(4, 4, .64);
        $out .= '<ellipse class="ring" cx="' . round($cx, 1) . '" cy="' . round($cy, 1) . '" rx="26" ry="15" style="--d:0s"/>';
        $out .= '<ellipse class="ring" cx="' . round($cx, 1) . '" cy="' . round($cy, 1) . '" rx="26" ry="15" style="--d:1.7s"/>';
        $out .= '<circle class="halo" cx="' . round($cx, 1) . '" cy="' . round($cy, 1) . '" r="14"/><circle class="core" cx="' . round($cx, 1) . '" cy="' . round($cy, 1) . '" r="5"/>';

        // two agent panels in front
        $out .= $this->agent(5.9, 1.3, 2.1, 'R', self::BLUE, 1);
        $out .= $this->agent(1.3, 5.9, 2.1, 'L', self::VIOLET, 2);

        return $out;
    }

    /** A floating agent panel: avatar, two lines of text and a chat bubble, tied to the chip by a data link. */
    private function agent(float $a, float $b, float $c, string $face, string $col, int $i): string
    {
        $w = 2.4;
        $h = 1.6;
        $t = .12;
        $panel = $face === 'R' ? $this->box($a, $b, $c, $t, $w, $h, $col, 'agent') : $this->box($a, $b, $c, $w, $t, $h, $col, 'agent');
        $fixed = $face === 'R' ? $a + $t : $b + $t;
        $u0 = ($face === 'R' ? $b : $a) + .15;
        $u1 = ($face === 'R' ? $b : $a) + $w - .15;
        $q = fn ($ua, $ub, $va, $vb) => $face === 'R'
            ? [$this->p($fixed, $ua, $vb), $this->p($fixed, $ub, $vb), $this->p($fixed, $ub, $va), $this->p($fixed, $ua, $va)]
            : [$this->p($ua, $fixed, $vb), $this->p($ub, $fixed, $vb), $this->p($ub, $fixed, $va), $this->p($ua, $fixed, $va)];
        $pt = fn ($u, $v) => $face === 'R' ? $this->p($fixed, $u, $v) : $this->p($u, $fixed, $v);

        [$ax, $ay] = $pt($u0 + .25, $c + $h - .32);
        $panel .= '<circle class="avatar" cx="' . round($ax, 1) . '" cy="' . round($ay, 1) . '" r="6.5" style="--c:' . $col . '"/>';
        $panel .= $this->poly($q($u0 + .55, $u1, $c + $h - .27, $c + $h - .17), 'bar');
        $panel .= $this->poly($q($u0 + .55, $u1 - .55, $c + $h - .45, $c + $h - .37), 'bar dim');
        $panel .= $this->poly($q($u0, $u1 - .35, $c + .38, $c + .62), 'bub', '--c:' . $col . ';--d:' . ($i * .6) . 's');
        $panel .= $this->poly($q($u0 + .5, $u1, $c + .12, $c + .3), 'bar dim');

        // data link from the panel down to the chip
        [$lx, $ly] = $pt(($u0 + $u1) / 2, $c);
        [$cx, $cy] = $this->p(4, 4, .64);
        $link = '<path class="flow link" d="M' . round($lx, 1) . ' ' . round($ly, 1) . 'L' . round($cx, 1) . ' ' . round($cy, 1) . '" style="--d:' . ($i * .5) . 's"/>';

        return $link . '<g class="lyr" style="--d:' . ($i * .9) . 's">' . $panel . '</g>';
    }

    private function projection(): string
    {
        $this->s = 28;
        $this->ox = 220;
        $this->oy = 96;
        $out = '<defs><linearGradient id="s3proj" x1="1" y1="0" x2="0" y2="0"><stop offset="0" style="stop-color:var(--accent-text)" stop-opacity=".05"/><stop offset="1" style="stop-color:var(--accent-text)" stop-opacity=".42"/></linearGradient></defs>';
        $out .= $this->ground(0, 0, 8, 8);
        $out .= $this->box(1.6, 1.6, 0, 3.2, 3.2, 3.8, self::VIOLET, 'bld');
        $a = 4.8;
        $out .= $this->cells('R', $a, 1.6, 4.8, .3, 3.5, 4, 5, 1);
        $out .= $this->cells('L', 4.8, 1.6, 4.8, .3, 3.5, 4, 5, 2);
        $pa = 7.4;
        $pb = 3.2;
        $beam = [$this->p($pa, $pb, 1.3), $this->p($a, 1.6, .3), $this->p($a, 1.6, 3.5), $this->p($a, 4.8, 3.5), $this->p($a, 4.8, .3)];
        $out .= '<polygon class="proj-beam" points="' . $this->pts($beam) . '" fill="url(#s3proj)"/>';
        $out .= $this->box($pa - .3, $pb - .5, .8, .9, 1, .55, self::BLUE, 'prj');
        $out .= $this->box($pa - .1, $pb - .2, .2, .4, .4, .6, self::VIOLET, 'prj');

        return $out;
    }

    private function display(): string
    {
        $this->s = 32;
        $this->ox = 400;
        $this->oy = 150;
        $out = $this->box(-1, -.6, -.2, 2.6, 7.4, .2, self::BLUE, 'ground');
        $out .= $this->box(.1, 1.1, 0, .3, .4, .7, self::VIOLET, 'stand');
        $out .= $this->box(.1, 4.7, 0, .3, .4, .7, self::VIOLET, 'stand');
        $out .= $this->box(0, 0, .7, .3, 6, 3.6, self::BLUE, 'wall');
        $out .= $this->cells('R', .3, 0, 6, .85, 4.15, 6, 4, 0);

        return $out;
    }

    /** AV performance: a concert stage with an LED backdrop, lighting truss, PA stacks, a DJ booth and a crowd. */
    private function stage(): string
    {
        $this->s = 25;
        $this->ox = 262;
        $this->oy = 150;
        $out = '<defs>';
        foreach (['v' => self::VIOLET, 'b' => self::BLUE, 'c' => self::CYAN] as $k => $hex) {
            $out .= '<linearGradient id="s3spot' . $k . '" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="' . $hex . '" stop-opacity=".7"/><stop offset="1" stop-color="' . $hex . '" stop-opacity="0"/></linearGradient>';
        }
        $out .= '</defs>';

        // floor, stage deck, LED backdrop
        $out .= $this->box(-.3, -.8, -.2, 8, 8.6, .2, self::BLUE, 'ground');
        $out .= $this->box(.5, -.4, 0, .22, .22, 5, self::VIOLET, 'truss');
        $out .= $this->box(0, 0, 0, 3.8, 7, .7, self::VIOLET, 'deck');
        $out .= $this->box(0, .2, .7, .28, 6.6, 3.4, self::BLUE, 'wall');
        $out .= $this->cells('R', .28, .35, 6.65, .95, 3.95, 8, 4, 2);

        // truss: back post, top beam, front post
        $out .= $this->box(.5, -.4, 4.9, .22, 7.8, .22, self::VIOLET, 'truss');
        $out .= $this->box(.5, 7.18, 0, .22, .22, 5.12, self::VIOLET, 'truss');

        // PA stacks on both wings of the deck
        foreach ([.3, 5.9] as $b) {
            $out .= $this->box(2.7, $b, .7, .85, .8, 1.9, self::VIOLET, 'pa');
            foreach ([1.15, 2.0] as $c) {
                [$x, $y] = $this->p(3.55, $b + .4, .7 + $c);
                $out .= '<ellipse class="cone" cx="' . round($x, 1) . '" cy="' . round($y, 1) . '" rx="5.4" ry="7.4"/>';
            }
        }

        // DJ booth with a lit top
        $out .= $this->box(1.6, 2.7, .7, .9, 1.6, .85, self::BLUE, 'booth');
        $out .= $this->box(1.75, 2.85, 1.55, .6, 1.3, .06, self::CYAN, 'lit');

        // spotlights hanging from the beam, beams falling on the deck
        $spots = [[1.1, 'v', -4], [2.6, 'c', 3], [4.2, 'b', -3], [5.8, 'v', 4]];
        foreach ($spots as $i => [$b, $k, $tilt]) {
            [$sx, $sy] = $this->p(.62, $b, 4.85);
            $beam = [[$sx, $sy], $this->p(3.6, $b - .75, .72), $this->p(3.6, $b + .75, .72)];
            $out .= '<polygon class="spot" points="' . $this->pts($beam) . '" fill="url(#s3spot' . $k . ')" style="transform-origin:' . round($sx, 1) . 'px ' . round($sy, 1) . 'px;--t:' . $tilt . 'deg;--d:' . ($i * .7) . 's"/>';
            $out .= '<circle class="lamp" cx="' . round($sx, 1) . '" cy="' . round($sy + 3, 1) . '" r="3.6"/>';
        }

        // crowd in front of the stage
        for ($row = 0; $row < 4; $row++) {
            for ($col = 0; $col < 9; $col++) {
                $a = 4.5 + $row * .75 + (($col * 3) % 2) * .2;
                $b = .2 + $col * .78 + ($row % 2) * .35;
                if ($b > 7.1) continue;
                [$x, $y] = $this->p($a, $b, .45);
                $out .= '<circle class="head" cx="' . round($x, 1) . '" cy="' . round($y, 1) . '" r="3.4" style="--d:' . ((($row * 9 + $col) % 7) * .3) . 's"/>';
            }
        }

        return $out;
    }

    private function blocks(): string
    {
        $this->s = 30;
        $this->ox = 260;
        $this->oy = 70;
        $out = $this->ground(0, 0, 7, 7);
        $list = [
            [0.6, 0.6, 1.4, 1.5, 2.2, self::BLUE], [2.7, 0.6, 1.2, 1.5, 3.4, self::VIOLET], [4.8, 0.6, 1.4, 1.4, 1.6, self::CYAN],
            [0.6, 2.7, 1.5, 1.4, 1.2, self::VIOLET], [2.8, 2.8, 1.3, 1.3, 4.2, self::CYAN], [4.8, 2.7, 1.4, 1.6, 2.6, self::BLUE],
            [0.6, 4.8, 1.5, 1.4, 2.8, self::CYAN], [2.8, 4.9, 1.3, 1.2, 1.5, self::BLUE], [4.8, 4.8, 1.4, 1.4, 3.1, self::VIOLET],
        ];
        usort($list, fn ($x, $y) => ($x[0] + $x[1]) <=> ($y[0] + $y[1]));
        foreach ($list as $i => [$a, $b, $w, $d, $h, $col]) {
            $out .= $this->box($a, $b, 0, $w, $d, $h, $col, 'blk');
            [$x, $y] = $this->p($a + $w / 2, $b + $d / 2, $h);
            $out .= '<circle class="spark" cx="' . round($x, 1) . '" cy="' . round($y - 4, 1) . '" r="2.4" style="--d:' . ($i * .5) . 's"/>';
        }

        return $out;
    }
}
