<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration { 
    public function up(): void
    {
        if (!Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('type')->nullable();
                $table->enum('channel', ['push','sms','email','inapp'])->default('inapp');
                $table->string('title')->nullable();
                $table->text('body')->nullable();
                $table->json('data')->nullable();
                $table->timestamp('sent_at')->nullable();
                $table->enum('status', ['pending','sent','failed'])->default('pending');
                $table->timestamp('created_at')->useCurrent();
                $table->index(['user_id','created_at']);
                $table->index(['channel','status','created_at']);
            });
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
