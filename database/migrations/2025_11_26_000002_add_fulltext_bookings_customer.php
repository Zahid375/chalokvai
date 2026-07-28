<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        try {
            $db = DB::selectOne("SELECT DATABASE() AS db")->db;
            $exists = DB::selectOne("SELECT COUNT(1) AS cnt FROM information_schema.statistics WHERE table_schema = ? AND table_name = ? AND index_name = ?", [$db, 'bookings', 'ft_bookings_customer_name_phone'])->cnt ?? 0;
            if ((int) $exists === 0) {
                // Add fulltext index if supported by engine; best-effort
                DB::statement("ALTER TABLE `bookings` ADD FULLTEXT INDEX `ft_bookings_customer_name_phone` (`customer_name`, `customer_phone`)");
            }
        } catch (\Throwable $e) {
            // ignore failures (engine may not support fulltext)
        }
    }

    public function down(): void
    {
        try {
            DB::statement("ALTER TABLE `bookings` DROP INDEX `ft_bookings_customer_name_phone`");
        } catch (\Throwable $e) {
        }
    }
};


