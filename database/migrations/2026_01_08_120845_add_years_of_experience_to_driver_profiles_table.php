<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Be defensive: only add the column if it doesn't already exist
        if (!Schema::hasColumn('driver_profiles', 'years_of_experience')) {
            Schema::table('driver_profiles', function (Blueprint $table) {
                $table->integer('years_of_experience')->nullable()->after('online_status');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('driver_profiles', 'years_of_experience')) {
            Schema::table('driver_profiles', function (Blueprint $table) {
                $table->dropColumn('years_of_experience');
            });
        }
    }
};
