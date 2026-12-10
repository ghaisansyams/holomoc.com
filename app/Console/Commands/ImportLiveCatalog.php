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
    /** Titles chosen for the new site that differ from the old one, so a re-import keeps them. */
    private const TITLES = [
        'ai-admin-agent' => 'Ola - AI Admin Agent',
        'ai-finance-agent' => 'Eva - AI Finance Agent',
        'ai-legal-agent' => 'Rea - AI Legal Agent',
        'ai-marketing-agent' => 'Ray - AI Digital Marketing Agent',
        'ai-customer-service-agent' => 'Ona - AI Customer Service Agent',
        'ai-medical-assistant' => 'HoloMedis AI Health Assistant',
        'smart-home-system-holozero' => 'HoloZero Smart System',
        '3d-car-configurator' => '3D Configurators',
        '3d-kitchen-configurator' => '3D Models',
        'holobox-showcase-static-or-interactive' => '3D Animation',
    ];

    /** Taken off the website for now; published again from the admin when wanted. */
    private const HIDDEN = ['smart-retail-smart-fitting-room'];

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
            'projection-mapping' => ['Projection Mapping', ['projection-mapping-1' => 'Projection Mapping (Object & Stage)', 'immersive-projection-1' => 'Immersive Projection Mapping', 'interactive-projection' => 'Interactive Projection Mapping', 'av-performance' => 'DJ Performance Visuals']],
            'display-content' => ['Display & Content', ['digital-signage' => 'Interactive Kiosk', 'video-wall' => 'Command Centre', '3d-visualization' => '3D Viz', 'content-production' => 'Content Production']],
            'interactive-media' => ['Interactive Media', ['interactive-visual-arts' => 'Interactive Visual Arts']],
            'other-works' => ['Other Works', ['simulation-experiences' => 'Simulation Experiences', 'hardware-software-works' => 'Hardware & Software Works']],
        ];
        $so = 0;
        foreach ($structure as $slug => [$name, $cats]) {
            $section = Section::updateOrCreate(['slug' => $slug], ['name' => $name, 'order' => ++$so, 'status' => 1]);
            $co = 0;
            foreach ($cats as $cslug => $cname) {
                // Content Production was taken off the menu: kept in the database, not shown.
                Category::updateOrCreate(['section_id' => $section->id, 'slug' => $cslug], ['name' => $cname, 'order' => ++$co, 'status' => $cslug === 'content-production' ? 0 : 1]);
            }
        }

        $images = 0;
        foreach ($groups as $products) {
            foreach ($products as $p) {
                $s = $p['category']['section'];
                $c = $p['category'];
                // AV Performance moved to Projection Mapping; the old site still lists it under Interactive Media.
                $section = Section::where('slug', $c['slug'] === 'av-performance' ? 'projection-mapping' : $s['slug'])->firstOrFail();
                $cat = Category::where('section_id', $section->id)->where('slug', $c['slug'])->firstOrFail();
                [$goal, $venue] = self::TAGS[$c['slug']] ?? [[], []];

                $product = Product::updateOrCreate(['slug' => $p['slug']], [
                    'category_id' => $cat->id, 'name' => self::TITLES[$p['slug']] ?? str_replace(' - ', ': ', $p['name']), 'summary' => $p['summary'],
                    'description' => $p['description'], 'status' => 1, 'publish_status' => $cat->status && !in_array($p['slug'], self::HIDDEN, true) ? 'published' : 'draft', 'published_at' => now(),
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
