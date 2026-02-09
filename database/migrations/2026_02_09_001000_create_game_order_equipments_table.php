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
        Schema::create('game_order_equipments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('game_order_id');
            $table->unsignedBigInteger('equipment_id');
            $table->string('equipment_name');
            $table->string('equipment_price');
            $table->integer('quantity')->default(1);
            $table->integer('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game_order_equipment');
    }
};
