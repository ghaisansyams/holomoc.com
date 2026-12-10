<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Rules\NotReservedSlug;
use App\Support\Cms\Sanitizer;
use App\Support\Icon;
use App\Support\Microsite;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Per-product page builder: ordered sections, draft copy, preview, publish. */
class MicrositeController extends Controller
{
    private function lang(Request $request): string
    {
        $l = $request->query('lang', 'en');
        if (config('holomoc.auto_translate')) return 'en';
        return array_key_exists($l, \App\Http\Middleware\SetLocale::LOCALES) ? $l : 'en';
    }

    public function edit(Request $request, Product $product)
    {
        $lang = $this->lang($request);
        $product->load('category.section', 'images');
        $ms = Microsite::forProduct($product, true, $lang);
        $ctx = [
            'icons' => Icon::names(), 'refs' => (object) [],
            'products' => Product::with('category.section')->where('status', 1)->where('id', '!=', $product->id)->orderBy('name')->get()
                ->map(fn ($p) => ['slug' => $p->slug, 'name' => $p->name, 'group' => $p->category?->section?->name ?? ''])->values(),
        ];

        return view('admin.microsite', [
            'lang' => $lang,
            'langs' => config('holomoc.auto_translate') ? ['en' => 'English'] : \App\Http\Middleware\SetLocale::LOCALES,
            'product' => $product,
            'data' => ['blocks' => $ms['blocks']],
            'schema' => Microsite::schema(),
            'ctx' => $ctx,
            'state' => $this->state($product),
            'goals' => config('holomoc.goals'),
            'venues' => config('holomoc.venues'),
            'categories' => \App\Models\Category::with('section')->where('status', 1)->get()->sortBy(fn ($c) => ($c->section->order ?? 0) * 100 + $c->order),
            'previewUrl' => route('cms-preview', ['mode' => 'on', 'to' => parse_url($product->url(), PHP_URL_PATH), 'lang' => $lang]),
        ]);
    }

    public function saveDraft(Request $request, Product $product)
    {
        $request->validate(['data' => 'required|array']);
        $f = ['k' => 'blocks', 't' => 'blocks', 'types' => Microsite::types(), 'common' => Microsite::common()];
        $clean = Sanitizer::value($f, $request->input('data.blocks'));
        $lang = $this->lang($request);
        $draft = $product->microsite_draft ?? $product->microsite ?? [];
        $draft = is_array($draft) ? $draft : [];
        if ($lang === 'en') {
            $draft['blocks'] = $clean;
        } else {
            $draft['locales'][$lang]['blocks'] = $clean;
        }
        $product->update(['microsite_draft' => $draft]);
        return response()->json(['ok' => true, 'state' => $this->state($product->refresh())]);
    }

    public function publish(Product $product)
    {
        if ($product->microsite_draft !== null) {
            $product->update(['microsite' => $product->microsite_draft, 'published_at' => now()]);
        } elseif ($product->microsite === null) {
            // Publishing the untouched default template makes it the stored microsite.
            $blocks = Microsite::defaults($product->load('images'));
            $product->update(['microsite' => ['blocks' => $blocks], 'microsite_draft' => ['blocks' => $blocks], 'published_at' => now()]);
        }
        return response()->json(['ok' => true, 'state' => $this->state($product->refresh())]);
    }

    public function discard(Product $product)
    {
        $product->update(['microsite_draft' => $product->microsite]);
        return response()->json(['ok' => true, 'reload' => true]);
    }

    /** Visibility + metadata that live on the product row, not inside the block list. */
    public function settings(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('products', 'slug')->ignore($product->id), new NotReservedSlug()],
            'category_id' => 'required|exists:categories,id',
            'tagline' => 'nullable|string|max:200',
            'summary' => 'required|string|max:255',
            'publish_status' => 'required|in:draft,published',
            'featured' => 'sometimes|boolean',
            'accent' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'seo_title' => 'nullable|string|max:160',
            'seo_description' => 'nullable|string|max:320',
            'og_image' => ['nullable', 'string', 'max:500', 'regex:#^(https?://[^\s]+|/[^\s]*|[A-Za-z0-9_\-./]+)$#'],
            'goal' => 'nullable|array', 'goal.*' => Rule::in(array_keys(config('holomoc.goals'))),
            'venue' => 'nullable|array', 'venue.*' => Rule::in(array_keys(config('holomoc.venues'))),
        ]);

        $product->update([
            'name' => $data['name'], 'slug' => $data['slug'], 'category_id' => $data['category_id'],
            'tagline' => $data['tagline'] ?? null, 'summary' => $data['summary'],
            'featured' => (bool) ($data['featured'] ?? false),
            'accent' => !empty($data['accent']) ? strtolower($data['accent']) : null,
            'seo_title' => $data['seo_title'] ?? null, 'seo_description' => $data['seo_description'] ?? null,
            'og_image' => ($data['og_image'] ?? '') ?: null,
            'tags' => ['goal' => array_values($data['goal'] ?? []), 'venue' => array_values($data['venue'] ?? [])],
            'publish_status' => $data['publish_status'],
            'published_at' => $data['publish_status'] === 'published' ? ($product->published_at ?? now()) : $product->published_at,
        ]);

        return response()->json(['ok' => true, 'state' => $this->state($product->refresh()), 'slug' => $product->slug]);
    }

    private function state(Product $p): array
    {
        return [
            'live' => $p->publish_status === 'published',
            'dirty' => $p->microsite_draft !== null && $p->microsite_draft !== $p->microsite || ($p->microsite === null && $p->microsite_draft !== null),
            'published_at' => $p->published_at?->diffForHumans(),
            'saved_at' => $p->updated_at?->diffForHumans(),
        ];
    }
}
