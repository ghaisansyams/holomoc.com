<?php

namespace App\Support;

use Illuminate\Support\Collection;

class Catalog
{
    /**
     * The venues and goals the given products are tagged with, most common first.
     * These tags already drive the product cards and the solution finder, so nothing here is invented.
     *
     * @return array{venues: string[], goals: string[]}
     */
    public static function facets(Collection $products, int $limit = 4): array
    {
        $pick = fn (string $key, array $labels) => $products
            ->flatMap(fn ($p) => (array) ($p->tags[$key] ?? []))
            ->filter(fn ($k) => isset($labels[$k]))
            ->countBy()->sortDesc()->keys()->take($limit)
            ->map(fn ($k) => __($labels[$k]))->values()->all();

        return ['venues' => $pick('venue', config('holomoc.venues')), 'goals' => $pick('goal', config('holomoc.goals'))];
    }

    public static function hook(?string $sectionSlug): string
    {
        $hooks = config('holomoc.hooks');

        return __($hooks[Scene3d::sectionKind($sectionSlug)] ?? $hooks['other']);
    }

    /**
     * One tile per category: its name, a link and the first product photo it has (null when the category is empty).
     *
     * @param iterable $categories
     * @return array<int, array{name: string, href: string, img: ?string, hint: string}>
     */
    public static function tiles(iterable $categories, Collection $products, callable $href): array
    {
        $out = [];
        foreach ($categories as $c) {
            $first = $products->firstWhere('category_id', $c->id);
            $out[] = [
                'name' => $c->name,
                'href' => $href($c),
                'img' => $first && $first->images->isNotEmpty() ? $first->coverUrl() : null,
                'hint' => $first ? __('View') : __('Coming soon'),
            ];
        }

        return $out;
    }
}
