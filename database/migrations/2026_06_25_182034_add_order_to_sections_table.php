<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->integer('order')->default(0)->after('status');
        });

        $sections = DB::table('sections')->orderBy('id')->get();
        foreach ($sections as $index => $section) {
            DB::table('sections')->where('id', $section->id)->update(['order' => $index + 1]);
        }
    }

    public function down(): void
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->dropColumn('order');
        });
    }
};
