<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // seeding cities from JSON disabled — city data should be managed separately in production
            return;
    }

    public function down(): void
    {
        // Intentionally leave data in place on rollback.
    }
};


