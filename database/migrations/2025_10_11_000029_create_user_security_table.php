<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('user_security')) {
            Schema::create('user_security', function (Blueprint $table) {
                $table->foreignId('user_id')->primary()->constrained('users')->onDelete('cascade');
                $table->boolean('two_factor_enabled')->default(false);
                $table->text('two_factor_secret')->nullable();
                $table->timestamp('password_set_at')->nullable();
                $table->unsignedSmallInteger('failed_login_attempts')->default(0);
                $table->timestamp('last_password_change_at')->nullable();
                $table->timestamps();
            });
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('user_security');
    }
};
