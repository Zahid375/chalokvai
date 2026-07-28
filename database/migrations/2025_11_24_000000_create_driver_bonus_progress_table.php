<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('driver_bonus_progress', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('driver_id')->index();
            $table->unsignedBigInteger('bonus_rule_id')->nullable()->index();
            $table->decimal('current_value', 12, 2)->default(0);
            $table->unsignedInteger('percent')->default(0);
            $table->json('meta')->nullable();
            $table->string('status', 32)->default('active');
            $table->timestamp('window_start')->nullable()->index();
            $table->timestamp('window_end')->nullable()->index();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();

            $table->unique(['driver_id', 'bonus_rule_id'], 'drv_bonus_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('driver_bonus_progress');
    }
};


