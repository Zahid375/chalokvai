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
        Schema::table('ratings', function (Blueprint $table) {
            // Uniqueness is not enforced in current DB state, so we skip dropUnique.

            // Add new columns for trip-based ratings
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->nullOnDelete()->after('role');
            $table->text('feedback')->nullable()->after('score');
            $table->foreignId('reviewer_id')->nullable()->constrained('users')->nullOnDelete()->after('updated_by');
        });
    }

    public function down(): void
    {
        Schema::table('ratings', function (Blueprint $table) {
            $table->dropForeign(['booking_id']);
            $table->dropColumn('booking_id');
            $table->dropColumn('feedback');
            $table->dropForeign(['reviewer_id']);
            $table->dropColumn('reviewer_id');
        });
    }
};
