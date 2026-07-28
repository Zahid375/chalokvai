<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration { 
    public function up(): void
    {
        if (!Schema::hasTable('admin_actions')) {
            Schema::create('admin_actions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('admin_id')->constrained('users')->onDelete('cascade');
                $table->string('action_type');
                $table->string('target_type');
                $table->unsignedBigInteger('target_id');
                $table->json('metadata')->nullable();
                $table->timestamp('created_at')->useCurrent();
                $table->index(['admin_id','created_at']);
                $table->index(['target_type','target_id']);
            });
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('admin_actions');
    }
};
