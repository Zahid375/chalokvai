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
        // Migrate existing trip ratings (Customer -> Driver)
        // booking_ratings table has: booking_id, rating, feedback, created_by_id (reviewer)
        // We need to fetch driver_id from bookings table to populate user_id (rated person)

        DB::statement("
            INSERT INTO ratings (user_id, role, score, feedback, booking_id, reviewer_id, created_at, updated_at, updated_by)
            SELECT 
                b.driver_id, 
                'driver', 
                br.rating, 
                br.feedback, 
                br.booking_id, 
                br.created_by_id, 
                br.created_at, 
                br.updated_at,
                br.created_by_id
            FROM booking_ratings br
            JOIN bookings b ON br.booking_id = b.id
            WHERE b.driver_id IS NOT NULL
              AND NOT EXISTS (SELECT 1 FROM ratings r WHERE r.booking_id = br.booking_id)
        ");
    }

    public function down(): void
    {
        // Optional: Remove migrated ratings? 
        // Safer to leave them or maybe delete where booking_id is not null?
        // DB::statement("DELETE FROM ratings WHERE booking_id IS NOT NULL");
    }
};
