<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('email');
            $table->string('phone_number');
            $table->text('address');
            $table->text('map_url')->nullable();
            $table->string('title')->nullable();
            $table->text('subtitle')->nullable();
            $table->string('background_image')->nullable();
            $table->string('brochure')->nullable();
            $table->text('description')->nullable();
            $table->string('description_image')->nullable();
            $table->text('description_summary')->nullable();
            $table->string('bank');
            $table->string('account_name');
            $table->string('account_number');
            $table->integer('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
