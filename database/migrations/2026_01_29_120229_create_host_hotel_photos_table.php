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
       Schema::create('host_hotel_photos', function (Blueprint $table) {
    $table->id();
    $table->foreignId('hotel_id')->constrained('host_hotels')->cascadeOnDelete();
    $table->string('path');
    $table->boolean('is_main')->default(false);
    $table->integer('sort_order')->default(0);
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('host_hotel_photos');
    }
};
