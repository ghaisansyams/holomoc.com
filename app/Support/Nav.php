<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Product;
use App\Models\Section;
use Illuminate\Support\Collection;

/** Turns the CMS navigation document into render-ready nodes for the left sidebar. */
class Nav
{
    public const PAGES = ['about' => 'About Us', 'articles' => 'Articles', 'clients' => 'Our Clients', 'inquiry' => 'Get In Touch', 'login' => 'Login', 'index' => 'Home'];

    public static function build(): array
    {
        $path = trim(request()->path(), '/');
        $sections = Section::with(['categories' => fn ($q) => $q->where('status', 1)->withCount(['products' => fn ($p) => $p->live()])->orderBy('order')])
            ->where('status', 1)->orderBy('order')->get();

        $items = Cms::doc('nav')['items'] ?? [];
        // A section with its own menu row (shown or hidden) is not repeated by the "all sections" row.
        $own = collect($items)->where('type', 'section')->pluck('ref')->all();
        $others = $sections->reject(fn ($s) => in_array($s->slug, $own, true))->values();

        $nodes = [];
        foreach ($items as $item) {
            if (!($item['visible'] ?? true)) continue;
            foreach (self::expand($item, ($item['type'] ?? '') === 'sections' ? $others : $sections) as $n) $nodes[] = $n;
        }

        return self::mark($nodes, $path);
    }

    private static function expand(array $item, Collection $sections): array
    {
        $type = $item['type'] ?? 'url';
        $label = trim($item['label'] ?? '');
        $kids = [];
        foreach ($item['children'] ?? [] as $child) {
            if (!($child['visible'] ?? true)) continue;
            foreach (self::expand($child, $sections) as $k) $kids[] = $k;
        }

        switch ($type) {
            case 'heading':
                return $label === '' ? [] : [['heading' => $label]];
            case 'home':
                return [self::node($label ?: __('Home'), $item['icon'] ?? 'home', route('index'), $kids)];
            case 'sections':
                return $sections->map(fn ($s) => self::sectionNode($s, $item))->all();
            case 'section':
                $s = $sections->firstWhere('slug', $item['ref'] ?? '');
                return $s ? [self::sectionNode($s, $item, $kids)] : [];
            case 'category':
                [$ss, $cs] = array_pad(explode('/', $item['ref'] ?? ''), 2, '');
                $s = $sections->firstWhere('slug', $ss);
                $c = $s?->categories->firstWhere('slug', $cs);
                return $c ? [self::node($label ?: $c->name, $item['icon'] ?? 'layers', route('products', [$s->slug, $c->slug]), $kids, $c->products_count)] : [];
            case 'product':
                [$ss, $cs, $ps] = array_pad(explode('/', $item['ref'] ?? ''), 3, '');
                $p = Product::live()->where('slug', $ps)->first();
                return $p && $p->category?->section ? [self::node($label ?: $p->name, $item['icon'] ?? 'cube', route('product-detail', [$p->category->section->slug, $p->category->slug, $p->slug]), $kids)] : [];
            case 'page':
                $ref = $item['ref'] ?? '';
                return isset(self::PAGES[$ref]) ? [self::node($label ?: __(self::PAGES[$ref]), $item['icon'] ?? 'news', route($ref), $kids)] : [];
            default: // url
                $href = $item['href'] ?? '';
                if (!preg_match('#^(/|https?://|mailto:|\#)#', $href)) return [];
                return [self::node($label ?: $href, $item['icon'] ?? 'arrow-ur', $href, $kids, null, preg_match('#^https?://#', $href) === 1)];
        }
    }

    private static function sectionNode(Section $s, array $item, array $kids = []): array
    {
        $auto = ($item['type'] ?? '') === 'sections' || ($item['children_auto'] ?? true);
        $cats = $s->categories;
        $top = $cats->filter(fn ($c) => !$c->parent_id || !$cats->contains('id', $c->parent_id));
        $tree = $top->map(function ($c) use ($s, $cats) {
            $sub = $cats->where('parent_id', $c->id)->values();
            $total = $c->products_count + $sub->sum('products_count');
            $node = self::node($c->name, null, route('products', [$s->slug, $c->slug]),
                $sub->map(fn ($g) => self::node($g->name, null, route('products', [$s->slug, $g->slug]), [], $g->products_count))->all(),
                $total);
            // Exactly one product: the menu opens its page directly.
            if ($total === 1 && ($p = Product::live()->with('category.section')->whereIn('category_id', $sub->pluck('id')->push($c->id))->first())) {
                $node['also'] = trim((string) parse_url($node['href'], PHP_URL_PATH), '/');
                $node['href'] = $p->url();
            }
            return $node;
        })->values()->all();
        $children = $kids ?: ($auto ? $tree : []);
        $label = trim($item['label'] ?? '') ?: $s->name;
        return self::node($label, ($item['icon'] ?? '') ?: Icon::forSection($s->slug), route('sections', $s->slug), $children, null, false, true);
    }

    private static function node(string $label, ?string $icon, string $href, array $children = [], ?int $count = null, bool $external = false, bool $all = false): array
    {
        return compact('label', 'icon', 'href', 'children', 'count', 'external', 'all');
    }

    /** Flag the active branch. A child match opens its parent. */
    private static function mark(array $nodes, string $path): array
    {
        foreach ($nodes as &$n) {
            if (isset($n['heading'])) continue;
            $p = trim((string) parse_url($n['href'], PHP_URL_PATH), '/');
            $n['children'] = self::mark($n['children'], $path);
            $childActive = collect($n['children'])->contains(fn ($c) => !empty($c['active']) || !empty($c['open']));
            $n['active'] = $n['external'] ? false : ($p === $path || (!empty($n['also']) && str_starts_with($path, $n['also'] . '/')));
            $n['open'] = !$n['external'] && ($childActive || ($p !== '' && str_starts_with($path, $p . '/')));
        }
        return $nodes;
    }
}
