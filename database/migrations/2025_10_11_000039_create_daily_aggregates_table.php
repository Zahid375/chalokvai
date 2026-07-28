<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration { 
    public function up(): void
    {
        if (!Schema::hasTable('daily_aggregates')) {
            Schema::create('daily_aggregates', function (Blueprint $table) {
                $table->id();
                $table->date('date');
                $table->unsignedBigInteger('city_id')->nullable();
                $table->string('metric_type');
                $table->string('metric_key')->nullable();
                $table->decimal('metric_value', 16, 4)->default(0);
                $table->timestamp('created_at')->useCurrent();
                $table->index(['date','metric_type']);
            });
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('daily_aggregates');
    }
};
