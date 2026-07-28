<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('booking_events')) {
            Schema::create('booking_events', function (Blueprint $table) {
                $table->id();
                $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
                $table->enum('actor_type', ['system','user','driver','admin']);
                $table->unsignedBigInteger('actor_id')->nullable();
                $table->string('event_type');
                $table->json('data')->nullable();
                $table->timestamp('created_at')->useCurrent();
                $table->index(['booking_id','created_at']);
                $table->index(['event_type','created_at']);
            });
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('booking_events');
    }
};
