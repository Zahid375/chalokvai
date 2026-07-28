<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('fare_settings', function (Blueprint $table) {
            $table->decimal('outstation_overtime_rate', 8, 2)->default(2.50)->after('outstation_one_way_charge');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fare_settings', function (Blueprint $table) {
            $table->dropColumn('outstation_overtime_rate');
        });
    }
};
