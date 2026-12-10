<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** AI Integration: two new titles, and Smart Fitting Room set to draft (hidden, can be published again in the admin). */
return new class extends Migration
{
    private const NAMES = [
        'ai-medical-assistant' => ['AI Medical Assistant', 'HoloMedis AI Health Assistant'],
        'smart-home-system-holozero' => ['Smart Home System: HoloZero', 'HoloZero Smart System'],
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
        // Only a product that still has the previous title, so one typed in the admin is never overwritten.
        foreach (self::NAMES as $slug => $names) {
            DB::table('products')->where('slug', $slug)->where('name', $names[$from])->update(['name' => $names[$to]]);
        }
        DB::table('products')->where('slug', 'smart-retail-smart-fitting-room')->update(['publish_status' => $publish]);
    }
};
