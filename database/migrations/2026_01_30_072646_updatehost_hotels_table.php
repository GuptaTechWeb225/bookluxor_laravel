<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('host_hotels', function (Blueprint $table) {
         
            $table->boolean('is_active')
                  ->default(true)
                  ->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('host_hotels', function (Blueprint $table) {
            $table->dropColumn(['status', 'is_active']);
        });
    }
};
