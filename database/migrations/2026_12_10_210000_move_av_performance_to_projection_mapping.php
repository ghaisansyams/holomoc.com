<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** AV Performance moves to the end of Projection Mapping and is renamed DJ Performance Visuals. The slug stays. */
return new class extends Migration
{
    public function up(): void
    {
        $this->move('display-content', 'projection-mapping', 4, 'AV Performance', 'DJ Performance Visuals');
    }

    public function down(): void
    {
        $this->move('projection-mapping', 'display-content', 5, 'DJ Performance Visuals', 'AV Performance');
    }

    private function move(string $from, string $to, int $order, string $oldName, string $newName): void
    {
        $source = DB::table('sections')->where('slug', $from)->value('id');
        $target = DB::table('sections')->where('slug', $to)->value('id');
        if (!$source || !$target) return;

        $id = DB::table('categories')->where('section_id', $source)->where('slug', 'av-performance')->value('id');
        if (!$id) return;

        DB::table('categories')->where('id', $id)->update(['section_id' => $target, 'order' => $order]);
        // A name typed in the admin is never overwritten.
        DB::table('categories')->where('id', $id)->where('name', $oldName)->update(['name' => $newName]);
    }
};
