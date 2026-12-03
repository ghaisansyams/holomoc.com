<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Product;
use App\Models\Section;
use Illuminate\Console\Command;

/**
 * Loads the draft Indonesian names and summaries for the real catalog.
 * Existing Indonesian text written in the admin is kept unless --force is given.
 */
class ImportTranslations extends Command
{
    protected $signature = 'catalog:import-translations {--force : Overwrite Indonesian text that already exists}';
    protected $description = 'Import draft Indonesian translations for the imported catalog';

    public function handle(): int
    {
        $data = json_decode(file_get_contents(database_path('seeders/data/translations-id.json')), true);
        $force = (bool) $this->option('force');
        $done = 0;

        foreach (['sections' => Section::class, 'categories' => Category::class] as $key => $model) {
            foreach ($data[$key] ?? [] as $slug => $fields) {
                $done += $this->apply($model::where('slug', $slug)->first(), $fields, $force);
            }
        }

        foreach ($data['products'] ?? [] as $slug => $row) {
            $p = Product::where('slug', $slug)->first();
            if (!$p) continue;
            // English becomes the base text only while the stored text is still the client's Indonesian original.
            if (isset($row['en_summary']) && trim($p->getRawOriginal('summary')) === trim($row['original_summary'])) {
                $p->summary = $row['en_summary'];
                $p->save();
            }
            $done += $this->apply($p, $row['id'] ?? [], $force);
        }

        $this->info("Applied Indonesian text to {$done} records.");
        return self::SUCCESS;
    }

    private function apply($model, array $fields, bool $force): int
    {
        if (!$model || !$fields) return 0;
        $existing = $model->translationsFor('id');
        $merged = $force ? array_merge($existing, $fields) : array_merge($fields, $existing);
        $model->setTranslations('id', $merged);
        $model->save();
        return 1;
    }
}
