<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('room_views', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // View name
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('room_views');
    }
};
