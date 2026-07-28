<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Use raw statements to avoid deferred execution issues
        try { DB::statement('ALTER TABLE `users` DROP INDEX `users_phone_country_phone_unique`'); } catch (\Throwable $e) {}
        try { DB::statement('ALTER TABLE `users` DROP INDEX `users_phone_phone_country_unique`'); } catch (\Throwable $e) {}
        // Some MySQL variants use DROP KEY synonym
        try { DB::statement('ALTER TABLE `users` DROP KEY `users_phone_country_phone_unique`'); } catch (\Throwable $e) {}
        try { DB::statement('ALTER TABLE `users` DROP KEY `users_phone_phone_country_unique`'); } catch (\Throwable $e) {}
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // No-op: do not reintroduce global unique constraints
        });
    }
};
