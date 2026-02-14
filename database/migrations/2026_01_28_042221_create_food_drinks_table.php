<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('food_drinks', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // Name of the amenity
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('food_drinks');
    }
};
