<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Helper closure: add index if missing
        $addIndexIfMissing = function (string $tableName, string $indexName, string $columnsSql) {
            $db = DB::selectOne("SELECT DATABASE() AS db")->db;
            $exists = DB::selectOne(
                "SELECT COUNT(1) AS cnt FROM information_schema.statistics WHERE table_schema = ? AND table_name = ? AND index_name = ?",
                [$db, $tableName, $indexName]
            )->cnt ?? 0;

            if ((int) $exists === 0) {
                DB::statement("ALTER TABLE `{$tableName}` ADD INDEX `{$indexName}` ({$columnsSql})");
            }
        };

        // bookings: support filtering by driver + status + completed time
        try {
            $addIndexIfMissing('bookings', 'idx_booking_driver_status_completed', 'driver_id, booking_status, completed_at');
        } catch (\Throwable $e) {
            // best-effort: don't fail the migration if the table/columns don't exist yet
        }

        // bookings: support admin querying by status and created_at
        try {
            $addIndexIfMissing('bookings', 'idx_booking_status_created_at', 'booking_status, created_at');
        } catch (\Throwable $e) {}

        // bookings: quick user-based queries
        try {
            $addIndexIfMissing('bookings', 'idx_booking_user_created_at', 'user_id, created_at');
        } catch (\Throwable $e) {}

        // driver_wallet_transactions: driver-centric queries including type/time
        try {
            $addIndexIfMissing('driver_wallet_transactions', 'idx_wallet_driver_type_created', 'driver_id, type, created_at');
        } catch (\Throwable $e) {}

        // payments: provider lookup and time-based scanning
        try {
            $addIndexIfMissing('payments', 'idx_payments_provider_payment', 'provider, provider_payment_id');
        } catch (\Throwable $e) {}

        try {
            $addIndexIfMissing('payments', 'idx_payments_created_at', 'created_at');
        } catch (\Throwable $e) {}
    }

    public function down(): void
    {
        $dropIfExists = function (string $tableName, string $indexName) {
            try {
                DB::statement("ALTER TABLE `{$tableName}` DROP INDEX `{$indexName}`");
            } catch (\Throwable $e) {
                // ignore
            }
        };

        $dropIfExists('bookings', 'idx_booking_driver_status_completed');
        $dropIfExists('bookings', 'idx_booking_status_created_at');
        $dropIfExists('bookings', 'idx_booking_user_created_at');
        $dropIfExists('driver_wallet_transactions', 'idx_wallet_driver_type_created');
        $dropIfExists('payments', 'idx_payments_provider_payment');
        $dropIfExists('payments', 'idx_payments_created_at');
    }
};


