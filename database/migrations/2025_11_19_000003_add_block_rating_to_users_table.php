<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users') && ! Schema::hasColumn('users', 'block_rating')) {
            Schema::table('users', function (Blueprint $table) {
                $table->decimal('block_rating', 3, 1)->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'block_rating')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('block_rating');
            });
        }
    }
};


