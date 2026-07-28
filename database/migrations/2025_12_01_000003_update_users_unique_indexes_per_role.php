<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop legacy unique constraints on single columns if they exist
            try { $table->dropUnique('users_phone_unique'); } catch (Throwable $e) {}
            try { $table->dropUnique('users_email_unique'); } catch (Throwable $e) {}

            // Ensure phone_country column exists for composite key
            if (!Schema::hasColumn('users', 'phone_country')) {
                $table->string('phone_country', 5)->nullable()->after('phone');
            }

            // Add per-role unique constraints
            // One customer per phone; one driver per phone; allows up to two users (one per role)
            $table->unique(['role', 'phone', 'phone_country'], 'users_role_phone_unique');
            // One customer per email; one driver per email; allows up to two users (one per role)
            $table->unique(['role', 'email'], 'users_role_email_unique');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            try { $table->dropUnique('users_role_phone_unique'); } catch (Throwable $e) {}
            try { $table->dropUnique('users_role_email_unique'); } catch (Throwable $e) {}
            // Optionally restore legacy uniques (commented out to avoid reintroducing global uniqueness)
            // $table->unique('phone');
            // $table->unique('email');
        });
    }
};
