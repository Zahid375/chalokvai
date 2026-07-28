<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('booking_locations')) {
            Schema::create('booking_locations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
                $table->unsignedTinyInteger('sequence')->default(0);
                $table->string('address')->nullable();
                $table->decimal('lat', 9, 6)->nullable();
                $table->decimal('lng', 9, 6)->nullable();
                $table->string('geohash', 12)->nullable();
                $table->timestamps();
                $table->index(['booking_id','sequence']);
            });
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('booking_locations');
    }
};
