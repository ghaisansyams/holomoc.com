<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** New titles for the three 3D Viz products. Slugs, photos and descriptions stay. */
return new class extends Migration
{
    private const NAMES = [
        '3d-car-configurator' => ['3D Car Configurator', '3D Configurators'],
        '3d-kitchen-configurator' => ['3D Kitchen Configurator', '3D Models'],
        'holobox-showcase-static-or-interactive' => ['Holobox Showcase (Static or Interactive)', '3D Animation'],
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
        // Only a product that still has the previous title, so one typed in the admin is never overwritten.
        foreach (self::NAMES as $slug => $names) {
            DB::table('products')->where('slug', $slug)->where('name', $names[$from])->update(['name' => $names[$to]]);
        }
    }
};
