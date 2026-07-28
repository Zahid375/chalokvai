<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fare_settings', function (Blueprint $table) {
            $table->id();
            $table->decimal('base_hourly', 10, 2)->default(200);
            $table->decimal('base_daily', 10, 2)->default(200);
            $table->decimal('base_outstation', 10, 2)->default(1200);
            $table->json('car_category_multipliers')->nullable(); // e.g., {"sedan":1, "suv":1.2}
            $table->json('transmission_multipliers')->nullable(); // e.g., {"manual":1, "automatic":1.1}
            $table->decimal('plus_tier_markup', 5, 4)->default(0.10); // 10% markup for Plus tier
            $table->decimal('one_way_discount', 5, 4)->default(0.30); // 30% discount for one-way outstation
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fare_settings');
    }
};
