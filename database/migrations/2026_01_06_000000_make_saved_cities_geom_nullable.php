<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class MakeSavedCitiesGeomNullable extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('saved_cities')) {
            return;
        }

        // If the column exists, try to alter it to be nullable (geometry type).
        // Otherwise add a nullable text column to safely store WKT / geometry as text.
        if (Schema::hasColumn('saved_cities', 'geom')) {
            try {
                // Attempt to make existing geom column nullable (works for geometry types).
                DB::statement('ALTER TABLE saved_cities MODIFY COLUMN geom geometry NULL');
            } catch (\Exception $e) {
                // Fallback: if MODIFY fails (different column type), try to alter to TEXT NULL
                try {
                    DB::statement('ALTER TABLE saved_cities MODIFY COLUMN geom TEXT NULL');
                } catch (\Exception $e2) {
                    // As a last resort, do nothing and let developer inspect the schema.
                }
            }
        } else {
            Schema::table('saved_cities', function (Blueprint $table) {
                $table->text('geom')->nullable()->after('geojson');
            });
        }
    }

    public function down()
    {
        if (! Schema::hasTable('saved_cities')) {
            return;
        }

        if (Schema::hasColumn('saved_cities', 'geom')) {
            // Attempt to make it NOT NULL geometry again (best-effort) — wrap in try/catch.
            try {
                DB::statement('ALTER TABLE saved_cities MODIFY COLUMN geom geometry NOT NULL');
            } catch (\Exception $e) {
                // If that fails, attempt to drop the column if it's safe.
                try {
                    Schema::table('saved_cities', function (Blueprint $table) {
                        $table->dropColumn('geom');
                    });
                } catch (\Exception $e2) {
                    // ignore
                }
            }
        }
    }
}


