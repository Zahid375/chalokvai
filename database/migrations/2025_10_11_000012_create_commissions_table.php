<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('commissions')) {
            Schema::create('commissions', function (Blueprint $table) {
                $table->id();
                $table->date('effective_from');
                $table->string('service_type')->nullable();
                $table->string('vehicle_class')->nullable();
                $table->foreignId('city_id')->nullable()->constrained('cities')->onDelete('set null');
                $table->decimal('percent', 5, 2)->default(0);
                $table->decimal('flat_fee', 12, 2)->nullable();
                $table->timestamps();
                $table->index(['effective_from']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('commissions');
    }
};
