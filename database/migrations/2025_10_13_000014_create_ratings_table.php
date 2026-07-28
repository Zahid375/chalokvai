<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('role', ['customer','driver']);
            $table->decimal('score', 2, 1)->default(0.0); // 0.0 - 5.0
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['user_id','role']);
            $table->index(['role','score']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
