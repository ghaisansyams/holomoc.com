<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->tinyInteger('show_digital_products')->default(1)->after('status');
            $table->tinyInteger('show_games')->default(1)->after('show_digital_products');
            $table->tinyInteger('show_equipments')->default(1)->after('show_games');
            $table->tinyInteger('show_articles')->default(1)->after('show_equipments');
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['show_digital_products', 'show_games', 'show_equipments', 'show_articles']);
        });
    }
};
