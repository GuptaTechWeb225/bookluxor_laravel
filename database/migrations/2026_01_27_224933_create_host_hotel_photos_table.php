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
    $table->foreignId('hotel_id')->constrained('host_hotels')->onDelete('cascade');

    $table->string('image'); // path
    $table->boolean('is_primary')->default(false); // cover image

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
