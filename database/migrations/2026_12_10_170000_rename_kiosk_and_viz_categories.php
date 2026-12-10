<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Second wording pass on Display & Content: Interactive Kiosk and 3D Viz. Slugs stay, so links keep working. */
return new class extends Migration
{
    private const NAMES = [
        'digital-signage' => ['Kiosk Display', 'Interactive Kiosk'],
        '3d-visualization' => ['3D Fiz', '3D Viz'],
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
        $section = DB::table('sections')->where('slug', 'display-content')->value('id');
        if (!$section) return;

        // Only a category that still has the previous name, so a name typed in the admin is never overwritten.
        foreach (self::NAMES as $slug => $names) {
            DB::table('categories')->where('section_id', $section)->where('slug', $slug)->where('name', $names[$from])->update(['name' => $names[$to]]);
        }
    }
};
