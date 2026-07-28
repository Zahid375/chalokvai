<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('login_activity')) {
            Schema::create('login_activity', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->enum('type', ['password','otp','token']);
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->boolean('success')->default(true);
                $table->string('reason')->nullable();
                $table->timestamp('created_at')->useCurrent();
                $table->index(['user_id','created_at']);
                $table->index(['ip_address','created_at']);
            });
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('login_activity');
    }
};
