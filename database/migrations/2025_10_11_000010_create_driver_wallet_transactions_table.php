<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('driver_wallet_transactions')) {
            Schema::create('driver_wallet_transactions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('driver_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('booking_id')->nullable()->constrained('bookings')->onDelete('set null');
                $table->enum('type', ['ride_earning','bonus','adjustment','payout','fee','penalty']);
                $table->enum('direction', ['credit','debit']);
                $table->decimal('amount', 12, 2);
                $table->char('currency', 3)->default('BDT');
                $table->string('description')->nullable();
                $table->timestamp('created_at')->useCurrent();
                $table->index(['driver_id', 'created_at']);
                $table->index(['booking_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('driver_wallet_transactions');
    }
};
