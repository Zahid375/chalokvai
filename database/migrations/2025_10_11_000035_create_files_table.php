<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration { 
    public function up(): void
    {
        if (!Schema::hasTable('files')) {
            Schema::create('files', function (Blueprint $table) {
                $table->id();
                $table->string('owner_type');
                $table->unsignedBigInteger('owner_id');
                $table->string('path');
                $table->string('mime')->nullable();
                $table->unsignedBigInteger('size')->nullable();
                $table->string('checksum')->nullable();
                $table->enum('visibility', ['public','private'])->default('private');
                $table->timestamp('created_at')->useCurrent();
                $table->index(['owner_type','owner_id']);
            });
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('files');
    }
};
