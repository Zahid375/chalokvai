<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Create a dedicated payment_attempts table to track provider-level attempts
        if (!Schema::hasTable('payment_attempts')) {
            Schema::create('payment_attempts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('payment_id')->nullable()->constrained('payments')->onDelete('cascade');
                $table->foreignId('booking_id')->nullable()->constrained('bookings')->onDelete('set null');
                $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
                $table->string('provider')->nullable();
                $table->string('provider_attempt_id')->nullable();
                $table->enum('type', ['authorization','capture','refund','void','other'])->default('authorization');
                $table->enum('status', ['pending','authorized','succeeded','failed','void'])->default('pending');
                $table->decimal('amount', 12, 2)->nullable();
                $table->char('currency', 3)->nullable();
                $table->json('metadata')->nullable();
                $table->timestamps();

                $table->index(['payment_id']);
                $table->index(['booking_id']);
                $table->index(['status', 'created_at']);
            });
        }

        // Add more indexes to payments for high-scale queries
        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                // Add index on provider and provider_payment_id for fast lookups
                if (!Schema::hasColumn('payments', 'provider')) return;
                if (!Schema::hasColumn('payments', 'provider_payment_id')) return;
                $table->index(['provider', 'provider_payment_id']);
                // Ensure created_at index exists; some drivers rely on it
                $table->index(['created_at']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('payment_attempts')) {
            Schema::dropIfExists('payment_attempts');
        }

        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                // best-effort drops (MySQL will ignore if missing)
                try {
                    $table->dropIndex(['provider', 'provider_payment_id']);
                } catch (\Throwable $e) {}
                try {
                    $table->dropIndex(['created_at']);
                } catch (\Throwable $e) {}
            });
        }
    }
};
