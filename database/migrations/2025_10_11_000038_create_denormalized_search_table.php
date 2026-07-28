<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration { 
    public function up(): void
    {
        if (!Schema::hasTable('denormalized_search')) {
            Schema::create('denormalized_search', function (Blueprint $table) {
                $table->id();
                $table->string('resource_type');
                $table->unsignedBigInteger('resource_id');
                $table->longText('text');
                $table->timestamp('updated_at')->useCurrent();
                $table->index(['resource_type','resource_id']);
            });
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('denormalized_search');
    }
};
