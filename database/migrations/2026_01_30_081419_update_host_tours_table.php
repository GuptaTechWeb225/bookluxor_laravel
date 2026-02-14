<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('host_tours', function (Blueprint $table) {
            $table->enum('status', ['draft', 'pending', 'approved', 'rejected'])
                  ->default('draft')
                  ->after('age_limit'); // adjust 'after' column as needed
            $table->boolean('is_active')
                  ->default(true)
                  ->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('host_tours', function (Blueprint $table) {
            $table->dropColumn(['status', 'is_active']);
        });
    }
};
