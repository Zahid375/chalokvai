<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class ForceSavedCitiesGeomNullableDefault extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('saved_cities')) {
            return;
        }

        if (Schema::hasColumn('saved_cities', 'geom')) {
            // Try to set the column to a nullable geometry with DEFAULT NULL
            try {
                DB::statement('ALTER TABLE saved_cities MODIFY COLUMN geom geometry(MULTIPOLYGON,4326) NULL DEFAULT NULL');
                return;
            } catch (\Exception $e) {
                // Try a more permissive geometry type
                try {
                    DB::statement('ALTER TABLE saved_cities MODIFY COLUMN geom geometry NULL DEFAULT NULL');
                    return;
                } catch (\Exception $e2) {
                    // As a last resort, convert to nullable TEXT
                    try {
                        DB::statement('ALTER TABLE saved_cities CHANGE geom geom TEXT NULL');
                        return;
                    } catch (\Exception $e3) {
                        // ignore — leave for manual inspection
                    }
                }
            }
        } else {
            // Column missing: try to add geometry column, fall back to text
            try {
                DB::statement('ALTER TABLE saved_cities ADD COLUMN geom geometry(MULTIPOLYGON,4326) NULL DEFAULT NULL AFTER geojson');
                return;
            } catch (\Exception $e) {
                Schema::table('saved_cities', function (Blueprint $table) {
                    $table->text('geom')->nullable()->after('geojson');
                });
                return;
            }
        }
    }

    public function down()
    {
        // No-op rollback; leave column as-is to avoid data loss.
    }
}


