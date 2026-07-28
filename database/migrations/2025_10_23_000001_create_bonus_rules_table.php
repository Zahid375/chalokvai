<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bonus_rules', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->enum('type', ['trips_count','avg_rating','min_earning'])->index();
            $table->decimal('threshold', 10, 2)->default(0)->comment('Threshold value for the rule (meaning varies by type)');
            $table->integer('period_days')->default(30)->comment('Window (days) to evaluate the rule');
            $table->enum('reward_type', ['fixed','percentage'])->default('fixed');
            $table->decimal('reward_amount', 10, 2)->default(0)->comment('Amount or percentage to pay as bonus');
            $table->boolean('active')->default(true);
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bonus_rules');
    }
};
