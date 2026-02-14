<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('room_beds', function (Blueprint $table) {
            $table->id();
            $table->string('bed_type')->unique();
            $table->string('size')->nullable(); // width description
            $table->integer('default_count')->default(0); // default number of beds
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('room_beds');
    }
};
