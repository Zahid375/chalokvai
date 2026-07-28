<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('user_devices')) {
            Schema::create('user_devices', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->enum('platform', ['ios','android','web'])->nullable();
                $table->string('device_model')->nullable();
                $table->string('os_version')->nullable();
                $table->string('app_version')->nullable();
                $table->string('push_token')->nullable();
                $table->timestamp('last_seen_at')->nullable();
                $table->timestamps();
                $table->unique(['platform','push_token']);
                $table->index(['user_id']);
            });
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('user_devices');
    }
};
