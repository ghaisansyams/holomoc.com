<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** AV Performance (and its products) moves from Interactive Media to the end of Display & Content. */
return new class extends Migration
{
    public function up(): void
    {
        $this->move('interactive-media', 'display-content', 5);
    }

    public function down(): void
    {
        $this->move('display-content', 'interactive-media', 1);
    }

    private function move(string $from, string $to, int $order): void
    {
        $source = DB::table('sections')->where('slug', $from)->value('id');
        $target = DB::table('sections')->where('slug', $to)->value('id');
        if (!$source || !$target) return;

        DB::table('categories')->where('section_id', $source)->where('slug', 'av-performance')->update(['section_id' => $target, 'order' => $order]);
    }
};
