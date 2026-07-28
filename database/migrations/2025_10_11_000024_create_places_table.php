<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('places')) {
            Schema::create('places', function (Blueprint $table) {
                $table->id();
                $table->foreignId('city_id')->constrained('cities')->onDelete('cascade');
                $table->string('name')->nullable();
                $table->string('address')->nullable();
                $table->decimal('lat', 9, 6)->nullable();
                $table->decimal('lng', 9, 6)->nullable();
                $table->string('geohash', 12)->nullable();
                $table->enum('type', ['pickup','dropoff','poi','home','work','other'])->default('other');
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->index(['city_id','type']);
            });
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('places');
    }
};
