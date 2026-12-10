<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Display & Content menu revision: three categories renamed, Content Production taken off the site.
 * Slugs stay, so links keep working. Nothing is deleted: the category and its products can be switched back on in the admin.
 */
return new class extends Migration
{
    private const NAMES = [
        'digital-signage' => ['Digital Signage', 'Kiosk Display'],
        'video-wall' => ['Video Wall', 'Command Centre'],
        '3d-visualization' => ['3D Visualization', '3D Fiz'],
    ];

    public function up(): void
    {
        $this->apply(0, 1, 'draft');
    }

    public function down(): void
    {
        $this->apply(1, 0, 'published');
    }

    private function apply(int $from, int $to, string $publish): void
    {
        $section = DB::table('sections')->where('slug', 'display-content')->value('id');
        if (!$section) return;

        // Only rename a category that still carries the old name, so a name typed in the admin is never overwritten.
        foreach (self::NAMES as $slug => $names) {
            DB::table('categories')->where('section_id', $section)->where('slug', $slug)->where('name', $names[$from])->update(['name' => $names[$to]]);
        }

        $hidden = DB::table('categories')->where('section_id', $section)->where('slug', 'content-production');
        $id = $hidden->value('id');
        if (!$id) return;
        $hidden->update(['status' => $publish === 'draft' ? 0 : 1]);
        DB::table('products')->where('category_id', $id)->update(['publish_status' => $publish]);
    }
};
