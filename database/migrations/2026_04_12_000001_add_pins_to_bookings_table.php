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
        Schema::table('bookings', function (Blueprint $col) {
            $col->string('pickup_pin', 6)->nullable()->after('booking_status');
            $col->string('completion_pin', 6)->nullable()->after('pickup_pin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $col) {
            $col->dropColumn(['pickup_pin', 'completion_pin']);
        });
    }
};
