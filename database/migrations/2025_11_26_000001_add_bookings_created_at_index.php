<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        try {
            $db = DB::selectOne("SELECT DATABASE() AS db")->db;
            $exists = DB::selectOne("SELECT COUNT(1) AS cnt FROM information_schema.statistics WHERE table_schema = ? AND table_name = ? AND index_name = ?", [$db, 'bookings', 'idx_bookings_created_at'])->cnt ?? 0;
            if ((int) $exists === 0) {
                DB::statement("ALTER TABLE `bookings` ADD INDEX `idx_bookings_created_at` (`created_at`)");
            }
        } catch (\Throwable $e) {
            // best-effort: ignore if table missing or insufficient privileges
        }
    }

    public function down(): void
    {
        try {
            DB::statement("ALTER TABLE `bookings` DROP INDEX `idx_bookings_created_at`");
        } catch (\Throwable $e) {
        }
    }
};


