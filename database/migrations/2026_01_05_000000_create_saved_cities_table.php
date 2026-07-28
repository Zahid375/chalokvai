<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSavedCitiesTable extends Migration
{
    public function up()
    {
        Schema::create('saved_cities', function (Blueprint $table) {
            $table->id();
            $table->string('place_id')->nullable()->index();
            $table->string('name');
            $table->json('bbox')->nullable(); // { sw:{lat,lng}, ne:{lat,lng} }
            $table->json('geojson')->nullable(); // full polygon geojson
            $table->string('source')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('saved_cities');
    }
}


