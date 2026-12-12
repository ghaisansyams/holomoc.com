<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Middleware\SetLocale;
use App\Models\Product;
use App\Models\SiteContent;
use App\Support\Cms;
use App\Support\Cms\Sanitizer;
use App\Support\Cms\Schemas;
use App\Support\Icon;
use Illuminate\Http\Request;

/** Draft / preview / publish editor for the keyed documents: home, nav, brand, contact. One version per language. */
class CmsController extends Controller
{
    public const DOCS = [
        'home' => ['Homepage', 'Hero, section order and visibility, featured products, services, contact call out.', '/'],
        'nav' => ['Navigation', 'The left sidebar: order, labels, icons, nesting, and where each item points.', '/'],
        'brand' => ['Site & brand', 'Logo, favicon, colours, fonts, footer, social links and SEO defaults.', '/'],
        'about' => ['About Us page', 'Company profile, how we work, vision, mission and team.', '/about-us'],
        'portfolio' => ['Portfolio', 'Projects on the Portfolio page; the first three also show on the homepage.', '/portfolio'],
        'clients' => ['Our Clients', 'Headline, key numbers, client logos (also on the homepage) and the closing call out.', '/clients'],
        'pages' => ['Catalog pages', 'Headlines and intro text of the All products and Articles pages.', '/all-products'],
        'contact' => ['Contact page', 'Headline, intro and "what happens next" steps of the Get In Touch page.', '/inquiry'],
    ];

    private function lang(Request $request): string
    {
        $l = $request->query('lang', 'en');
        if (config('holomoc.auto_translate')) return 'en';
        return array_key_exists($l, SetLocale::LOCALES) ? $l : 'en';
    }

    public function index()
    {
        $rows = SiteContent::whereIn('key', array_keys(self::DOCS))->get()->keyBy('key');
        $idRows = SiteContent::whereIn('key', array_map(fn ($k) => Cms::storeKey($k, 'id'), array_keys(self::DOCS)))->get()->keyBy('key');
        return view('admin.cms.index', ['docs' => self::DOCS, 'rows' => $rows, 'idRows' => $idRows]);
    }

    public function edit(Request $request, string $key)
    {
        abort_unless(isset(self::DOCS[$key]), 404);
        $lang = $this->lang($request);
        $row = Cms::row($key, $lang);

        return view('admin.cms.editor', [
            'key' => $key,
            'lang' => $lang,
            'langs' => config('holomoc.auto_translate') ? ['en' => 'English'] : SetLocale::LOCALES,
            'title' => self::DOCS[$key][0],
            'blurb' => self::DOCS[$key][1],
            'previewTo' => self::DOCS[$key][2],
            'previewUrl' => route('cms-preview', ['mode' => 'on', 'to' => self::DOCS[$key][2], 'lang' => $lang]),
            'schema' => Schemas::for($key),
            'data' => Cms::editable($key, $lang),
            'state' => $this->state($row, $lang),
            'ctx' => [
                'icons' => Icon::names(),
                'refs' => $key === 'nav' ? Schemas::navRefs() : (object) [],
                'products' => Product::with('category.section')->where('status', 1)->orderBy('name')->get()
                    ->map(fn ($p) => ['slug' => $p->slug, 'name' => $p->name, 'group' => $p->category?->section?->name ?? ''])->values(),
            ],
            'defs' => ['nav' => Schemas::navItem()],
        ]);
    }

    public function save(Request $request, string $key)
    {
        abort_unless(isset(self::DOCS[$key]), 404);
        $lang = $this->lang($request);
        $request->validate(['data' => 'required|array']);
        $clean = Sanitizer::fields(Schemas::for($key), $request->input('data'));
        $row = Cms::saveDraft($key, $clean, $lang);
        return response()->json(['ok' => true, 'state' => $this->state($row, $lang)]);
    }

    public function publish(Request $request, string $key)
    {
        abort_unless(isset(self::DOCS[$key]), 404);
        $lang = $this->lang($request);
        $row = Cms::publish($key, $lang);
        return response()->json(['ok' => true, 'state' => $this->state($row, $lang)]);
    }

    public function discard(Request $request, string $key)
    {
        abort_unless(isset(self::DOCS[$key]), 404);
        Cms::discard($key, $this->lang($request));
        return response()->json(['ok' => true, 'reload' => true]);
    }

    public function unpublish(Request $request, string $key)
    {
        abort_unless(isset(self::DOCS[$key]), 404);
        $lang = $this->lang($request);
        Cms::unpublish($key, $lang);
        return response()->json(['ok' => true, 'state' => $this->state(Cms::row($key, $lang), $lang)]);
    }

    private function state(?SiteContent $row, string $lang = 'en'): array
    {
        return [
            'live' => (bool) $row?->published,
            'dirty' => (bool) $row?->hasUnpublishedChanges(),
            'published_at' => $row?->published_at?->diffForHumans(),
            'saved_at' => $row?->updated_at?->diffForHumans(),
            // A language other than English with nothing saved falls back to the English version for visitors.
            'fallback' => $lang !== 'en' && !$row,
        ];
    }
}
