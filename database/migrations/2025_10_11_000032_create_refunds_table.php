<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration { 
    public function up(): void
    {
        if (!Schema::hasTable('refunds')) {
            Schema::create('refunds', function (Blueprint $table) {
                $table->id();
                $table->foreignId('payment_id')->constrained('payments')->onDelete('cascade');
                $table->decimal('amount', 12, 2);
                $table->string('reason')->nullable();
                $table->string('provider_refund_id')->nullable();
                $table->enum('status', ['pending','succeeded','failed'])->default('pending');
                $table->timestamps();
            });
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('refunds');
    }
};
