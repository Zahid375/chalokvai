<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('booking_id')->nullable()->constrained('bookings')->onDelete('set null');
                $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
                $table->decimal('amount', 12, 2);
                $table->char('currency', 3)->default('BDT');
                $table->string('provider');
                $table->string('provider_payment_id')->nullable();
                $table->enum('status', ['pending','authorized','captured','failed','refunded','void'])->default('pending');
                $table->timestamp('authorized_at')->nullable();
                $table->timestamp('captured_at')->nullable();
                $table->timestamp('refunded_at')->nullable();
                $table->timestamps();
                $table->index(['booking_id']);
                $table->index(['user_id', 'created_at']);
                $table->index(['status', 'created_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
