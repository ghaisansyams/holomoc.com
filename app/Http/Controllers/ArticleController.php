<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\Article;
use App\Models\Setting;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function articles(Request $request)
    {
        $setting = Setting::where('status', 1)->latest()->first();
        if ($setting && !$setting->show_articles) {
            return view('unavailable');
        }

        if ($request->wantsJson()) {
            $search = $request->input('search', '');
            $sort = $request->input('sort', 'desc');
            $tagSlug = $request->input('tag', '');

            $tagName = null;
            if ($tagSlug) {
                $tag = Tag::where('slug', $tagSlug)->first();
                $tagName = $tag ? $tag->name : null;
            }

            $articles = Article::where('status', 1)
                ->where('article_status', 1)
                ->with(['articleImages', 'tags'])
                ->when($search, function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%');
                })
                ->when($tagSlug, function ($query) use ($tagSlug) {
                    $query->whereHas('tags', function ($q) use ($tagSlug) {
                        $q->where('slug', $tagSlug);
                    });
                })
                ->orderBy('created_at', strtoupper($sort) === 'ASC' ? 'ASC' : 'DESC')
                ->paginate(16);

            return response()->json([
                'articles' => $articles->items(),
                'tag_name' => $tagName,
                'pagination' => [
                    'current_page' => $articles->currentPage(),
                    'last_page' => $articles->lastPage(),
                    'per_page' => $articles->perPage(),
                    'total' => $articles->total(),
                ],
            ]);
        }

        return view('articles');
    }

    public function articleDetail($slug)
    {
        $setting = Setting::where('status', 1)->latest()->first();
        if ($setting && !$setting->show_articles) {
            return view('unavailable');
        }

        $article = Article::where('slug', $slug)
            ->where('status', 1)
            ->with(['articleImages', 'articleVideos', 'tags'])
            ->firstOrFail();

        if ($article->article_status != 1) {
            return redirect()->route('articles');
        }

        return view('article-detail', compact('article'));
    }
}