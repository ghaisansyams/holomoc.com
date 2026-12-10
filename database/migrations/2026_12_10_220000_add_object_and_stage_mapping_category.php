<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Projection Mapping gets a "Projection Mapping (Object & Stage)" menu entry, with no products yet.
 * It takes over the empty category that carried the section's own name and was therefore never listed.
 */
return new class extends Migration
{
    private const OLD = 'Projection Mapping';
    private const NEW = 'Projection Mapping (Object & Stage)';

    public function up(): void
    {
        $section = DB::table('sections')->where('slug', 'projection-mapping')->value('id');
        if (!$section) return;

        $existing = DB::table('categories')->where('section_id', $section)->where('slug', 'projection-mapping-1');
        if ($existing->exists()) {
            $existing->where('name', self::OLD)->update(['name' => self::NEW]);
            return;
        }
        DB::table('categories')->insert(['section_id' => $section, 'name' => self::NEW, 'slug' => 'projection-mapping-1', 'order' => 1, 'status' => 1, 'created_at' => now(), 'updated_at' => now()]);
    }

    public function down(): void
    {
        DB::table('categories')->where('slug', 'projection-mapping-1')->where('name', self::NEW)->update(['name' => self::OLD]);
    }
};
