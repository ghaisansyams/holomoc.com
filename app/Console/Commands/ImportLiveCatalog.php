<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Models\ArticleImage;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Section;
use App\Models\Tag;
use App\Support\MediaStore;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Loads the real holomoc.com catalog (products, categories, articles) from the bundled JSON snapshot
 * and downloads its images. Nothing here is invented: names, descriptions and pictures come from the live site.
 */
class ImportLiveCatalog extends Command
{
    protected $signature = 'catalog:import-live {--fresh : Remove existing sections, categories, products and articles first} {--no-images : Skip image downloads}';
    protected $description = 'Import the real holomoc.com catalog snapshot';

    /** Finder tags are editorial, so they are guessed per category and editable in the CMS. */
    private const TAGS = [
        'ai-agents' => [['operate'], ['office']],
        'ai-integration' => [['operate', 'sell'], ['mall', 'office']],
        'immersive-projection-1' => [['attract', 'inform'], ['museum', 'event']],
        'interactive-projection' => [['attract'], ['mall', 'event']],
        'digital-signage' => [['inform', 'sell'], ['mall', 'office']],
        '3d-visualization' => [['sell', 'attract'], ['mall', 'event']],
        'content-production' => [['attract', 'inform'], ['event', 'museum']],
        'av-performance' => [['attract'], ['event']],
        'simulation-experiences' => [['attract'], ['mall', 'event']],
        'hardware-software-works' => [['attract', 'sell'], ['mall', 'event']],
    ];

    public function handle(): int
    {
        $dir = database_path('seeders/data');
        $groups = json_decode(file_get_contents($dir . '/live-products.json'), true);
        $articles = json_decode(file_get_contents($dir . '/live-articles.json'), true);

        if ($this->option('fresh')) {
            DB::table('article_tags')->delete();
            DB::table('article_images')->delete();
            DB::table('articles')->delete();
            DB::table('product_images')->delete();
            DB::table('products')->delete();
            DB::table('categories')->delete();
            DB::table('sections')->delete();
        }

        // Navigation as it appears on holomoc.com, including categories that have no product yet.
        $structure = [
            'ai-solutions' => ['AI Solutions', ['ai-agents' => 'AI Agents', 'ai-integration' => 'AI Integration']],
            'projection-mapping' => ['Projection Mapping', ['projection-mapping-1' => 'Projection Mapping', 'immersive-projection-1' => 'Immersive Projection', 'interactive-projection' => 'Interactive Projection']],
            'display-content' => ['Display & Content', ['digital-signage' => 'Digital Signage', 'video-wall' => 'Video Wall', '3d-visualization' => '3D Visualization', 'content-production' => 'Content Production']],
            'interactive-media' => ['Interactive Media', ['av-performance' => 'AV Performance', 'interactive-visual-arts' => 'Interactive Visual Arts']],
            'other-works' => ['Other Works', ['simulation-experiences' => 'Simulation Experiences', 'hardware-software-works' => 'Hardware & Software Works']],
        ];
        $so = 0;
        foreach ($structure as $slug => [$name, $cats]) {
            $section = Section::updateOrCreate(['slug' => $slug], ['name' => $name, 'order' => ++$so, 'status' => 1]);
            $co = 0;
            foreach ($cats as $cslug => $cname) {
                Category::updateOrCreate(['section_id' => $section->id, 'slug' => $cslug], ['name' => $cname, 'order' => ++$co, 'status' => 1]);
            }
        }

        $images = 0;
        foreach ($groups as $products) {
            foreach ($products as $p) {
                $s = $p['category']['section'];
                $section = Section::where('slug', $s['slug'])->firstOrFail();
                $c = $p['category'];
                $cat = Category::where('section_id', $section->id)->where('slug', $c['slug'])->firstOrFail();
                [$goal, $venue] = self::TAGS[$c['slug']] ?? [[], []];

                $product = Product::updateOrCreate(['slug' => $p['slug']], [
                    'category_id' => $cat->id, 'name' => str_replace(' - ', ': ', $p['name']), 'summary' => $p['summary'],
                    'description' => $p['description'], 'status' => 1, 'publish_status' => 'published', 'published_at' => now(),
                    'tags' => ['goal' => $goal, 'venue' => $venue],
                ]);

                foreach ($p['images'] ?? [] as $img) {
                    $path = $this->fetch($img['image']);
                    if (!$path) continue;
                    ProductImage::firstOrCreate(['product_id' => $product->id, 'image' => $path]);
                    MediaStore::register($path, $product->name, 'Products');
                    $images++;
                }
            }
        }

        foreach ($articles as $a) {
            $article = Article::updateOrCreate(['slug' => $a['slug']], [
                'name' => $a['name'], 'summary' => $a['summary'], 'description' => $a['description'],
                'article_status' => 1, 'status' => 1, 'published_at' => $a['created_at'],
            ]);
            foreach ($a['article_images'] ?? [] as $img) {
                $path = $this->fetch($img['image']);
                if (!$path) continue;
                ArticleImage::firstOrCreate(['article_id' => $article->id, 'image' => $path]);
                MediaStore::register($path, $article->name, 'Articles');
            }
            $tagIds = [];
            foreach ($a['tags'] ?? [] as $t) {
                $tagIds[] = Tag::firstOrCreate(['slug' => $t['slug']], ['name' => $t['name']])->id;
            }
            $article->tags()->syncWithoutDetaching($tagIds);
        }

        // Catalog structure changed: sidebar and settings caches must not serve the old tree.
        \Illuminate\Support\Facades\Cache::flush();

        $this->info(sprintf('Imported %d sections, %d categories, %d products, %d articles, %d images.',
            Section::count(), Category::count(), Product::count(), Article::count(), $images));
        return self::SUCCESS;
    }

    private function fetch(string $path): ?string
    {
        $disk = Storage::disk('public');
        if ($disk->exists($path)) return $path;
        if ($this->option('no-images')) return null;
        $res = Http::timeout(30)->withHeaders(['User-Agent' => 'Mozilla/5.0'])->get('https://holomoc.com/storage/' . $path);
        if (!$res->ok()) {
            $this->warn('Could not download ' . $path);
            return null;
        }
        $disk->put($path, $res->body());
        return $path;
    }
}
