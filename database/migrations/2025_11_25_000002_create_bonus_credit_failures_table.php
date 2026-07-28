<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bonus_credit_failures', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('driver_id')->nullable()->index();
            $table->unsignedBigInteger('bonus_rule_id')->nullable()->index();
            $table->text('error_message')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bonus_credit_failures');
    }
};


