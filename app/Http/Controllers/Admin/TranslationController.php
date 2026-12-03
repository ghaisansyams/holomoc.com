<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Product;
use App\Models\Section;
use App\Support\Cms;
use Illuminate\Http\Request;

/**
 * One page to write the Indonesian version of names, summaries, descriptions and SEO text.
 * English stays in the normal records; Indonesian lives in the `translations` column and is optional.
 */
class TranslationController extends Controller
{
    public const LOCALE = 'id';

    /** type => [model, label, fields (key => [label, kind, max])]. */
    private function map(): array
    {
        return [
            'sections' => [Section::class, 'Sections', ['name' => ['Name', 'text', 120], 'description' => ['Description', 'area', 1000]]],
            'categories' => [Category::class, 'Categories', ['name' => ['Name', 'text', 120], 'description' => ['Description', 'area', 1000]]],
            'products' => [Product::class, 'Products', [
                'name' => ['Name', 'text', 255], 'tagline' => ['Tagline', 'text', 200], 'summary' => ['Summary', 'area', 255],
                'description' => ['Description (basic HTML allowed)', 'html', 40000], 'seo_title' => ['SEO title', 'text', 160], 'seo_description' => ['SEO description', 'area', 320],
            ]],
            'articles' => [Article::class, 'Articles', [
                'name' => ['Title', 'text', 255], 'summary' => ['Summary', 'area', 255],
                'description' => ['Body (basic HTML allowed)', 'html', 60000], 'seo_title' => ['SEO title', 'text', 160], 'seo_description' => ['SEO description', 'area', 320],
            ]],
        ];
    }

    public function index(Request $request)
    {
        $map = $this->map();
        $tab = array_key_exists($request->query('tab'), $map) ? $request->query('tab') : 'sections';
        [$model, , $fields] = $map[$tab];

        $query = $model::query();
        if (in_array($tab, ['sections', 'categories', 'products', 'articles'], true)) {
            $query->where('status', 1);
        }
        $rows = $query->orderBy('id')->get();

        $counts = [];
        foreach ($map as $t => [$m]) {
            $counts[$t] = ['total' => $m::where('status', 1)->count(), 'done' => $m::where('status', 1)->get()->filter(fn ($r) => $r->translationsFor(self::LOCALE) !== [])->count()];
        }

        return view('admin.translations', ['tabs' => $map, 'tab' => $tab, 'rows' => $rows, 'fields' => $fields, 'counts' => $counts, 'locale' => self::LOCALE]);
    }

    public function update(Request $request, string $type, int $id)
    {
        $map = $this->map();
        abort_unless(isset($map[$type]), 404);
        [$model, , $fields] = $map[$type];
        $row = $model::findOrFail($id);

        $in = $request->input('fields', []);
        abort_unless(is_array($in), 422);
        $clean = [];
        foreach ($fields as $key => [, $kind, $max]) {
            $v = $in[$key] ?? '';
            if (!is_string($v)) continue;
            $v = $kind === 'html' ? Cms::clean(mb_substr($v, 0, $max)) : trim(preg_replace('/\p{C}+/u', ' ', mb_substr($v, 0, $max)));
            if ($v !== '') $clean[$key] = $v;
        }

        $row->setTranslations(self::LOCALE, $clean);
        $row->save();

        return response()->json(['ok' => true, 'done' => $clean !== []]);
    }
}
