<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('driver_commission_dues')) {
            Schema::create('driver_commission_dues', function (Blueprint $table) {
                $table->id();
                $table->foreignId('driver_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('booking_id')->nullable()->constrained('bookings')->onDelete('set null');
                $table->decimal('amount', 12, 2);
                $table->decimal('remaining', 12, 2);
                $table->enum('status', ['open','partially_settled','settled','cancelled'])->default('open');
                $table->string('idempotency_key')->nullable();
                $table->json('meta')->nullable();
                $table->timestamps();

                $table->index(['driver_id', 'status']);
                $table->index(['booking_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('driver_commission_dues');
    }
};
