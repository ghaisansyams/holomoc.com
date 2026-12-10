<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** "Mapping" added to the two projection category names. Slugs stay, so links keep working. */
return new class extends Migration
{
    private const NAMES = [
        'immersive-projection-1' => ['Immersive Projection', 'Immersive Projection Mapping'],
        'interactive-projection' => ['Interactive Projection', 'Interactive Projection Mapping'],
    ];

    public function up(): void
    {
        $this->apply(0, 1);
    }

    public function down(): void
    {
        $this->apply(1, 0);
    }

    private function apply(int $from, int $to): void
    {
        $section = DB::table('sections')->where('slug', 'projection-mapping')->value('id');
        if (!$section) return;

        // Only a category that still has the previous name, so a name typed in the admin is never overwritten.
        foreach (self::NAMES as $slug => $names) {
            DB::table('categories')->where('section_id', $section)->where('slug', $slug)->where('name', $names[$from])->update(['name' => $names[$to]]);
        }
    }
};
