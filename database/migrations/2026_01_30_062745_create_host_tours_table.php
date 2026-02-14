<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('host_tours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('host_id')->constrained('hosts')->onDelete('cascade');

            $table->string('name');
            $table->foreignId('tour_type_id')->constrained('tour_types')->onDelete('restrict');
            $table->tinyInteger('rating')->default(0);

            $table->text('description')->nullable();
            $table->string('age_limit')->nullable();

            $table->decimal('price_adult', 12, 2)->nullable();
            $table->decimal('price_child', 12, 2)->nullable();
            $table->enum('free_cancellation', ['yes','no'])->nullable();
            $table->enum('taxes_included', ['yes','no'])->nullable();

            $table->timestamps();
        });

        // Highlights table
        Schema::create('host_tour_highlights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('host_tour_id')->constrained('host_tours')->onDelete('cascade');
            $table->string('highlight');
            $table->timestamps();
        });

      Schema::create('host_tour_slots', function (Blueprint $table) {
    $table->id();
    $table->foreignId('host_tour_id')->constrained('host_tours')->onDelete('cascade');
    $table->string('slot'); // morning, evening, night
    $table->timestamps();
});


        // Languages table (many-to-many)
        Schema::create('host_tour_languages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('host_tour_id')->constrained('host_tours')->onDelete('cascade');
            $table->foreignId('language_id')->constrained('languages')->onDelete('restrict');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('host_tour_languages');
        Schema::dropIfExists('host_tour_slots');
        Schema::dropIfExists('host_tour_highlights');
        Schema::dropIfExists('host_tours');
    }
};
