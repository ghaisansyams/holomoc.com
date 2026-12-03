<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Inquiry;
use App\Models\Media;
use App\Models\Product;
use App\Models\Section;
use App\Models\SiteContent;

class DashboardController extends Controller
{
    /** Every number here is a live query; an empty database shows zeros and empty lists. */
    public function dashboard()
    {
        $live = Product::where('status', 1);
        $stats = [
            'products' => (clone $live)->count(),
            'published' => (clone $live)->where('publish_status', 'published')->count(),
            'drafts' => (clone $live)->where('publish_status', 'draft')->count(),
            'sections' => Section::where('status', 1)->count(),
            'categories' => Category::where('status', 1)->count(),
            'articles' => Article::where('status', 1)->count(),
            'articles_published' => Article::where('status', 1)->where('article_status', 1)->count(),
            'media' => Media::count(),
            'inquiries' => Inquiry::where('status', 1)->count(),
        ];

        $recent = collect()
            ->merge(Product::where('status', 1)->latest('updated_at')->limit(8)->get()->map(fn ($p) => ['type' => 'Product', 'title' => $p->name, 'at' => $p->updated_at, 'url' => route('admin.product.microsite', $p), 'draft' => $p->publish_status === 'draft' || $p->hasUnpublishedChanges()]))
            ->merge(Article::where('status', 1)->latest('updated_at')->limit(8)->get()->map(fn ($a) => ['type' => 'Article', 'title' => $a->name, 'at' => $a->updated_at, 'url' => route('admin.article.index'), 'draft' => $a->article_status != 1]))
            ->merge(SiteContent::latest('updated_at')->limit(8)->get()->map(fn ($d) => ['type' => 'Page content', 'title' => ucfirst($d->key), 'at' => $d->updated_at, 'url' => route('admin.cms.edit', $d->key), 'draft' => $d->hasUnpublishedChanges()]))
            ->sortByDesc('at')->take(10)->values();

        $attention = collect([
            ['n' => $stats['drafts'], 'text' => 'products are hidden drafts', 'url' => route('admin.product.index')],
            ['n' => Product::where('status', 1)->whereNotNull('microsite_draft')->get()->filter->hasUnpublishedChanges()->count(), 'text' => 'microsites have unpublished changes', 'url' => route('admin.product.index')],
            ['n' => Product::where('status', 1)->doesntHave('images')->count(), 'text' => 'products have no image', 'url' => route('admin.product.index')],
            ['n' => Media::where('type', 'image')->where(fn ($q) => $q->whereNull('alt')->orWhere('alt', ''))->count(), 'text' => 'images are missing alt text', 'url' => route('admin.media.index')],
            ['n' => SiteContent::all()->filter->hasUnpublishedChanges()->count(), 'text' => 'page documents have unpublished changes', 'url' => route('admin.cms.index')],
        ])->filter(fn ($a) => $a['n'] > 0)->values();

        return view('admin.dashboard', compact('stats', 'recent', 'attention'));
    }
}
