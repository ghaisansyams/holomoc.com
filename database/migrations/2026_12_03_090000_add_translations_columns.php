<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tables = ['products', 'categories', 'sections', 'articles'];

    public function up(): void
    {
        foreach ($this->tables as $t) {
            // Per language overrides, e.g. {"id": {"name": "...", "summary": "..."}}. English stays in the normal columns.
            Schema::table($t, fn (Blueprint $table) => $table->json('translations')->nullable());
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $t) {
            Schema::table($t, fn (Blueprint $table) => $table->dropColumn('translations'));
        }
    }
};
