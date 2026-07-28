<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Note: MySQL/MariaDB do not support partial unique indexes easily.
        // We will add supportive composite indexes and rely on application-level validation
        // to enforce: max two users per phone/email and unique per role per phone/email.
        Schema::table('users', function (Blueprint $table) {
            // Composite index for phone + country + role (for fast lookups)
            if (!Schema::hasColumn('users', 'phone_country')) {
                $table->string('phone_country', 5)->nullable()->after('phone');
            }
            $table->index(['phone', 'phone_country']);
            $table->index(['phone', 'phone_country', 'role']);
            $table->index(['email', 'role']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['phone', 'phone_country']);
            $table->dropIndex(['phone', 'phone_country', 'role']);
            $table->dropIndex(['email', 'role']);
        });
    }
};
