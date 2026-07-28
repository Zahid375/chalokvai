<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('customer_profiles')) {
            Schema::create('customer_profiles', function (Blueprint $table) {
                $table->foreignId('user_id')->primary()->constrained('users')->onDelete('cascade');
                $table->foreignId('default_city_id')->nullable()->constrained('cities')->onDelete('set null');
                $table->unsignedBigInteger('preferred_payment_method_id')->nullable();
                $table->json('preferences')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_profiles');
    }
};
