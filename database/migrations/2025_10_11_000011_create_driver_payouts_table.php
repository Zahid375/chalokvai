<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('driver_payouts')) {
            Schema::create('driver_payouts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('driver_id')->constrained('users')->onDelete('cascade');
                $table->decimal('amount', 12, 2);
                $table->char('currency', 3)->default('USD');
                $table->json('destination')->nullable();
                $table->enum('status', ['pending','processing','paid','failed'])->default('pending');
                $table->timestamp('requested_at')->useCurrent();
                $table->timestamp('processed_at')->nullable();
                $table->timestamps();
                $table->index(['driver_id', 'status', 'requested_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('driver_payouts');
    }
};
