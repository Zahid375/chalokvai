<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration { 
    public function up(): void
    {
        if (!Schema::hasTable('audits')) {
            Schema::create('audits', function (Blueprint $table) {
                $table->id();
                $table->string('actor_type')->nullable();
                $table->unsignedBigInteger('actor_id')->nullable();
                $table->string('action');
                $table->string('resource_type');
                $table->unsignedBigInteger('resource_id');
                $table->json('changes')->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('audits');
    }
};
