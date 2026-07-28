<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('driver_vehicles')) {
            Schema::create('driver_vehicles', function (Blueprint $table) {
                $table->id();
                $table->foreignId('driver_id')->constrained('users')->onDelete('cascade');
                $table->string('make')->nullable();
                $table->string('model')->nullable();
                $table->unsignedSmallInteger('year')->nullable();
                $table->string('color')->nullable();
                $table->string('plate_number')->unique();
                $table->string('vin')->nullable()->unique();
                $table->unsignedSmallInteger('capacity')->nullable();
                $table->enum('status', ['pending','approved','rejected','inactive'])->default('pending');
                $table->date('insurance_expiry')->nullable();
                $table->date('registration_expiry')->nullable();
                $table->timestamps();
                $table->index(['driver_id','status']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('driver_vehicles');
    }
};
