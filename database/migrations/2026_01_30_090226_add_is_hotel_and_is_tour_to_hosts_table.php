<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hosts', function (Blueprint $table) {
            $table->tinyInteger('is_hotel')
                  ->default(0)
                  ->after('id')
                  ->comment('0 = no hotel, 1 = hotel added');

            $table->tinyInteger('is_tour')
                  ->default(0)
                  ->after('is_hotel')
                  ->comment('0 = no tour, 1 = tour added');
        });
    }

    public function down(): void
    {
        Schema::table('hosts', function (Blueprint $table) {
            $table->dropColumn(['is_hotel', 'is_tour']);
        });
    }
};
