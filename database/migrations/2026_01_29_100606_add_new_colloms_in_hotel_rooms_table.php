<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotel_rooms', function (Blueprint $table) {
            $table->boolean('is_nonrefund')->default(false);
            $table->boolean('is_weekly')->default(false);
            $table->json('discounts')->nullable(); // group-size discounts
            $table->string('cancelWindow')->nullable();
            $table->string('cancelCharge')->nullable();
            $table->decimal('nonRefundDiscount', 5, 2)->nullable();
            $table->decimal('nonRefundPrice', 10, 2)->nullable();
            $table->decimal('weeklyDiscount', 5, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('hotel_rooms', function (Blueprint $table) {
            $table->dropColumn([
                'is_nonrefund',
                'is_weekly',
                'discounts',
                'cancelWindow',
                'cancelCharge',
                'nonRefundDiscount',
                'nonRefundPrice',
                'weeklyDiscount'
            ]);
        });
    }
};
