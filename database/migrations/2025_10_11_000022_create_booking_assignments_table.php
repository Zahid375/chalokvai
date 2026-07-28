<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('booking_assignments')) {
            Schema::create('booking_assignments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
                $table->foreignId('driver_id')->constrained('users')->onDelete('cascade');
                $table->enum('status', ['offered','accepted','declined','expired','auto_assigned'])->default('offered');
                $table->timestamp('offered_at')->useCurrent();
                $table->timestamp('responded_at')->nullable();
                $table->timestamps();
                $table->index(['driver_id','status','offered_at']);
                $table->index(['booking_id']);
            });
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('booking_assignments');
    }
};
