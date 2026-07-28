<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('saved_city_import_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('saved_city_id')->nullable()->index();
            $table->bigInteger('osm_id')->nullable()->index();
            $table->string('status')->default('failed'); // failed, success
            $table->integer('attempts')->default(1);
            $table->text('error')->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('saved_city_import_logs');
    }
};


