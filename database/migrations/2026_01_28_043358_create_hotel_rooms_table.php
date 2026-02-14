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
        Schema::create('hotel_rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained('host_hotels')->cascadeOnDelete();

            $table->string('room_name')->nullable();
            $table->foreignId('room_type_id')->nullable()->constrained('room_details')->nullOnDelete();

            $table->integer('total_rooms')->default(1);
            $table->integer('max_guests')->default(1);

            $table->decimal('room_size', 8, 2)->nullable();
            $table->enum('room_size_unit', ['sqm', 'sqft'])->nullable();

            $table->boolean('smoking_allowed')->default(false);

            $table->decimal('base_price', 10, 2);
            $table->string('currency', 10)->default('INR');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotel_rooms');
    }
};
