<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('driver_wallets')) {
            Schema::create('driver_wallets', function (Blueprint $table) {
                $table->foreignId('driver_id')->primary()->constrained('users')->onDelete('cascade');
                $table->decimal('balance', 12, 2)->default(0);
                $table->char('currency', 3)->default('BDT');
                $table->timestamp('updated_at')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('driver_wallets');
    }
};
