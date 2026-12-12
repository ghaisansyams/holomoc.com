<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Product;
use App\Models\Section;
use App\Models\Setting;
use App\Support\Art;
use App\Support\Cms;
use App\Support\Microsite;
use App\Support\Nav;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

/** Public catalog: home, section, category, per-product microsite, articles and contact. */
class CatalogController extends Controller
{
    public function __construct()
    {
        View::composer('catalog.*', function ($view) {
            $search = $this->products()->with('category.section', 'images')->orderBy('name')->get()
                ->filter(fn ($p) => $p->category?->section)
                ->map(fn ($p) => ['t' => $p->name, 's' => $p->summary, 'g' => $p->category->section->name . ' / ' . $p->category->name, 'u' => $p->url(), 'a' => $p->coverUrl(), 'k' => $p->slug])
                ->values();

            $view->with([
                'nav' => Nav::build(),
                'brand' => Cms::doc('brand'),
                'previewing' => Cms::previewing(),
                'contact' => Setting::where('status', 1)->first(),
                'searchIndex' => $search,
            ]);
        });
    }

    /** Published products, or every non-deleted one while an admin previews drafts. */
    private function products()
    {
        return Product::query()->when(Cms::previewing(), fn ($q) => $q->where('status', 1), fn ($q) => $q->live());
    }

    public function index()
    {
        $home = Cms::doc('home');
        $all = $this->products()->with(['category.section', 'images'])->orderBy('name')->get()->filter(fn ($p) => $p->category?->section)->values();

        $pick = function (array $slugs, $fallback, int $n) use ($all) {
            $chosen = collect($slugs)->map(fn ($s) => $all->firstWhere('slug', $s))->filter()->values();
            return $chosen->isNotEmpty() ? $chosen : $fallback->take($n)->values();
        };

        $featuredFallback = $all->where('featured', true)->values();
        if ($featuredFallback->isEmpty()) $featuredFallback = $all->sortByDesc('created_at')->values();
        $projectsFallback = $all->filter(fn ($p) => $p->category->section->slug === 'other-works')->values();

        foreach ($home['blocks'] as &$b) {
            if ($b['type'] === 'featured') $b['_items'] = $pick($b['products'] ?? [], $featuredFallback, 4);
            if ($b['type'] === 'projects') $b['_items'] = $pick($b['products'] ?? [], $projectsFallback, 3);
        }
        unset($b);

        $finder = $all->map(fn ($p) => [
            'slug' => $p->slug, 'name' => $p->name, 'tagline' => $p->tagline ?: \Illuminate\Support\Str::limit($p->summary, 80),
            'goal' => $p->tags['goal'] ?? [], 'venue' => $p->tags['venue'] ?? [],
            'url' => $p->url(), 'art' => $p->coverUrl(), 'group' => $p->category->section->name,
        ])->values();

        $heroPics = $featuredFallback->filter(fn ($p) => $p->images->isNotEmpty())->take(3)->map(fn ($p) => ['src' => $p->coverUrl(), 'name' => $p->name, 'url' => $p->url()])->values();

        return view('catalog.home', [
            'heroPics' => $heroPics,
            'home' => $home,
            'finder' => $finder,
            'sectionCards' => Section::with(['categories' => fn ($q) => $q->where('status', 1)->orderBy('order')])->where('status', 1)->orderBy('order')->get()
                ->each(function ($s) use ($all) {
                    $mine = $all->filter(fn ($p) => $p->category->section_id === $s->id);
                    $s->solutions = $mine->count();
                    $s->thumb = $mine->first(fn ($p) => $p->images->isNotEmpty())?->coverUrl();
                }),
            'articles' => Article::live()->with('articleImages')->latest()->limit(3)->get(),
        ]);
    }

    public function sections($section)
    {
        $section = Section::with(['categories' => fn ($q) => $q->where('status', 1)->orderBy('order')])->where('slug', $section)->where('status', 1)->firstOrFail();
        $products = $this->products()->whereIn('category_id', $section->categories->pluck('id'))->with(['category.section', 'images'])->orderBy('name')->get();

        return view('catalog.section', compact('section', 'products'));
    }

    public function category($section, $category)
    {
        $section = Section::where('slug', $section)->where('status', 1)->firstOrFail();
        $found = Category::where('slug', $category)->where('section_id', $section->id)->where('status', 1)->first();
        if (!$found) return $this->moved($category);
        $category = $found;
        $ids = Category::where('parent_id', $category->id)->where('status', 1)->pluck('id')->push($category->id);
        $products = $this->products()->whereIn('category_id', $ids)->with(['category.section', 'images'])->orderBy('name')->get();

        // Only one product here: go straight to it. From two products on, the visitor chooses on the category page.
        if ($products->count() === 1 && !Cms::previewing()) return redirect()->to($products->first()->url());

        return view('catalog.category', compact('section', 'category', 'products'));
    }

    public function productDetail($section, $category, $slug)
    {
        $section = Section::where('slug', $section)->firstOrFail();
        $found = Category::where('slug', $category)->where('section_id', $section->id)->first();
        if (!$found) return $this->moved($category, $slug);
        $category = $found;
        $product = $this->products()->where('slug', $slug)->where('category_id', $category->id)->with(['category.section', 'images'])->firstOrFail();

        $ms = Microsite::forProduct($product, Cms::previewing());

        $related = $this->products()->where('id', '!=', $product->id)
            ->whereHas('category', fn ($q) => $q->where('section_id', $section->id))
            ->with(['category.section', 'images'])
            ->orderByRaw('category_id = ? DESC', [$category->id])
            ->limit(3)->get();

        return view('catalog.product', compact('section', 'category', 'product', 'ms', 'related'));
    }

    /** A category that was moved to another section: send old links to its new address. */
    private function moved(string $category, ?string $product = null)
    {
        $now = Category::where('slug', $category)->where('status', 1)->whereHas('section', fn ($q) => $q->where('status', 1))->with('section')->get();
        abort_unless($now->count() === 1, 404);
        $section = $now->first()->section->slug;

        return redirect()->route($product ? 'product-detail' : 'products', array_filter([$section, $category, $product]), 301);
    }

    /** Every published product from every section and category on one page, with a section filter and search. */
    public function allProducts()
    {
        $products = $this->products()->with(['category.section', 'images'])->get()
            ->filter(fn ($p) => $p->category?->section)
            ->sort(fn ($a, $b) => [$a->category->section->order, $a->category->order, $a->name] <=> [$b->category->section->order, $b->category->order, $b->name])
            ->values();

        $sections = Section::where('status', 1)->orderBy('order')->get()
            ->map(fn ($s) => (object) ['slug' => $s->slug, 'name' => $s->name, 'count' => $products->where('category.section_id', $s->id)->count()])
            ->filter(fn ($s) => $s->count > 0)->values();

        $categoryCount = $products->pluck('category_id')->unique()->count();

        return view('catalog.all-products', compact('products', 'sections', 'categoryCount') + ['page' => Cms::doc('pages')]);
    }

    public function articles(Request $request)
    {
        $this->guardArticles();
        $tag = $request->query('tag');
        $articles = Article::live()->with(['articleImages', 'tags'])
            ->when($tag, fn ($q) => $q->whereHas('tags', fn ($t) => $t->where('slug', $tag)))
            ->latest()->paginate(12)->withQueryString();
        $tags = \App\Models\Tag::whereHas('articles', fn ($q) => $q->live())->orderBy('name')->get();

        return view('catalog.articles', compact('articles', 'tags', 'tag') + ['page' => Cms::doc('pages')]);
    }

    public function article(string $slug)
    {
        $this->guardArticles();
        $article = Article::where('slug', $slug)->where('status', 1)
            ->when(!Cms::previewing(), fn ($q) => $q->where('article_status', 1))
            ->with(['articleImages', 'articleVideos', 'tags'])->firstOrFail();
        $more = Article::live()->where('id', '!=', $article->id)->with('articleImages')->latest()->limit(3)->get();

        return view('catalog.article', compact('article', 'more'));
    }

    private function guardArticles(): void
    {
        $s = Setting::where('status', 1)->latest()->first();
        abort_if($s && isset($s->show_articles) && !$s->show_articles, 404);
    }

    public function about()
    {
        return view('catalog.about', ['page' => Cms::doc('about')]);
    }

    public function portfolio()
    {
        return view('catalog.portfolio', ['page' => Cms::doc('portfolio')]);
    }

    public function clients()
    {
        return view('catalog.clients', ['page' => Cms::doc('clients')]);
    }

    public function inquiry(Request $request)
    {
        $product = $request->filled('product')
            ? $this->products()->with('category.section')->where('slug', $request->product)->first()
            : null;

        return view('catalog.contact', ['product' => $product, 'page' => Cms::doc('contact')]);
    }

    public function art(string $kind, string $variant, string $seed)
    {
        abort_unless(in_array($kind, ['ai', 'projection', 'display', 'interactive', 'other'], true)
            && in_array($variant, ['card', 'wide', 'square', 'card-light', 'wide-light', 'square-light'], true), 404);

        $svg = Art::svg($kind, $seed, $variant);

        // Write-through cache: the next request is served as a static file by the web server.
        $dir = public_path("art/{$kind}/{$variant}");
        if (is_dir($dir) || @mkdir($dir, 0755, true)) {
            @file_put_contents("{$dir}/{$seed}.svg", $svg);
        }

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    /** Language switch: remembered in the session and a one year cookie, then back to the page the visitor was on. */
    public function lang(Request $request, string $locale)
    {
        abort_unless(array_key_exists($locale, \App\Http\Middleware\SetLocale::LOCALES), 404);
        session(['locale' => $locale]);
        $prev = url()->previous();
        $to = parse_url($prev, PHP_URL_HOST) === $request->getHost() ? $prev : url('/');
        return redirect($to)->withCookie(cookie('locale', $locale, 60 * 24 * 365));
    }

    /** Admin-only switch that makes public pages show drafts. */
    public function preview(Request $request, string $mode)
    {
        abort_unless(\Illuminate\Support\Facades\Auth::check() && (int) \Illuminate\Support\Facades\Auth::user()->role === 0, 403);
        $mode === 'on' ? session(['cms.preview' => true]) : session()->forget('cms.preview');
        if (array_key_exists((string) $request->query('lang'), \App\Http\Middleware\SetLocale::LOCALES)) {
            session(['locale' => $request->query('lang')]);
        }
        $to = $request->query('to', '/');
        return redirect(str_starts_with($to, '/') && !str_starts_with($to, '//') ? $to : '/');
    }
}
