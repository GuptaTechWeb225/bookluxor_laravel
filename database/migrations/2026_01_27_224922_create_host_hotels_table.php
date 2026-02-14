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
        Schema::create('host_hotels', function (Blueprint $table) {
             $table->id();
    $table->foreignId('host_id')->constrained('hosts')->onDelete('cascade');

    $table->string('name');
    $table->foreignId('property_type_id');
    $table->tinyInteger('star_rating')->nullable(); // 0–5

    // Location
    $table->string('address');
    $table->string('city');
    $table->string('country');
    $table->decimal('latitude', 10, 7);
    $table->decimal('longitude', 10, 7);

    // Rules
    $table->time('checkin_from')->nullable();
    $table->time('checkin_until')->nullable();
    $table->time('checkout_from')->nullable();
    $table->time('checkout_until')->nullable();

    $table->enum('children_allowed', ['yes','no'])->default('yes');
    $table->enum('pets_allowed', ['yes','no','request'])->default('no');

    $table->enum('status', ['draft','pending','approved','rejected'])->default('draft');

    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('host_hotels');
    }
};
