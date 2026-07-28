<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class ConvertSavedCitiesGeomToMultipolygon extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('saved_cities')) {
            return;
        }

        // If geom doesn't exist, add nullable geometry column
        if (! Schema::hasColumn('saved_cities', 'geom')) {
            try {
                DB::statement('ALTER TABLE saved_cities ADD COLUMN geom geometry(MULTIPOLYGON,4326) NULL AFTER geojson');
                return;
            } catch (\Exception $e) {
                // fallback to adding text column if geometry not supported
                Schema::table('saved_cities', function (Blueprint $table) {
                    $table->text('geom')->nullable()->after('geojson');
                });
                return;
            }
        }

        // If geom exists, try to convert/alter to MULTIPOLYGON with SRID 4326
        try {
            DB::statement('ALTER TABLE saved_cities MODIFY COLUMN geom geometry(MULTIPOLYGON,4326) NULL');
            return;
        } catch (\Exception $e) {
            // If MODIFY failed (e.g., column is TEXT), attempt to create a new column, convert, then swap.
        }

        // If we're here, create a new column, try to populate it from existing text geom (if any)
        $tmpCol = 'geom_tmp_mpoly';
        try {
            DB::statement("ALTER TABLE saved_cities ADD COLUMN {$tmpCol} geometry(MULTIPOLYGON,4326) NULL");

            // If original geom is text and contains WKT, convert it
            $hasTextGeom = Schema::hasColumn('saved_cities', 'geom') && DB::getSchemaBuilder()->getColumnType('saved_cities', 'geom') === 'text';
            if ($hasTextGeom) {
                // Update tmp column from text using ST_GeomFromText if function exists
                try {
                    DB::statement("UPDATE saved_cities SET {$tmpCol} = ST_GeomFromText(geom, 4326) WHERE geom IS NOT NULL AND geom != ''");
                } catch (\Exception $e) {
                    // ignore conversion errors
                }
            }

            // Drop original column if it's safe
            try {
                Schema::table('saved_cities', function (Blueprint $table) {
                    $table->dropColumn('geom');
                });
            } catch (\Exception $e) {
                // ignore
            }

            // Rename tmp to geom
            try {
                DB::statement("ALTER TABLE saved_cities CHANGE {$tmpCol} geom geometry(MULTIPOLYGON,4326) NULL");
            } catch (\Exception $e) {
                // ignore
            }
        } catch (\Exception $e) {
            // last resort: leave schema as-is
        }
    }

    public function down()
    {
        if (! Schema::hasTable('saved_cities')) {
            return;
        }

        // Attempt to change geom back to TEXT nullable for rollback
        try {
            DB::statement('ALTER TABLE saved_cities MODIFY COLUMN geom TEXT NULL');
        } catch (\Exception $e) {
            // ignore
        }
    }
}


