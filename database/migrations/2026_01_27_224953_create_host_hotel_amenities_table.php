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
        Schema::create('host_hotel_amenities', function (Blueprint $table) {
              $table->id();
    $table->foreignId('hotel_id')->constrained('host_hotels')->onDelete('cascade');
    $table->foreignId('amenity_id')->constrained('hotel_amenities')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('host_hotel_amenities');
    }
};
