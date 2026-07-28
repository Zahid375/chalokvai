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
        Schema::table('driver_bonus_progress', function (Blueprint $table) {
            $table->timestamp('credited_at')->nullable()->index();
            $table->unsignedBigInteger('reward_transaction_id')->nullable()->index();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('driver_bonus_progress', function (Blueprint $table) {
            $table->dropColumn(['credited_at', 'reward_transaction_id']);
        });
    }
};


