<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration { 
    public function up(): void
    {
        if (!Schema::hasTable('feature_flags')) {
            Schema::create('feature_flags', function (Blueprint $table) {
                $table->string('key')->primary();
                $table->json('value')->nullable();
                $table->timestamp('updated_at')->useCurrent();
            });
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('feature_flags');
    }
};
