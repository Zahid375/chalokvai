<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('booking_ratings')) {
            Schema::create('booking_ratings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
                $table->unsignedTinyInteger('rating');
                $table->text('feedback')->nullable();
                $table->string('created_by_type')->default('user');
                $table->unsignedBigInteger('created_by_id');
                $table->timestamps();
                $table->unique(['booking_id']);
            });
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('booking_ratings');
    }
};
