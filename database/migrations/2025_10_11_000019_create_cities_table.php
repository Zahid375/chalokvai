<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('cities')) {
            Schema::create('cities', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('country_code', 2);
                $table->string('state_code', 10)->nullable();
                $table->string('timezone', 64)->default('UTC');
                $table->boolean('active')->default(true);
                $table->timestamps();
                $table->unique(['name','country_code']);
                $table->index(['country_code']);
            });
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('cities');
    }
};
