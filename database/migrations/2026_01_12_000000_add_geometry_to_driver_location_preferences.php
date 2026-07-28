<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddGeometryToDriverLocationPreferences extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('driver_location_preferences')) {
            return;
        }

        // Add place_id, bbox, geojson for from/to and geom columns (try geometry, fallback to text)
        Schema::table('driver_location_preferences', function (Blueprint $table) {
            if (! Schema::hasColumn('driver_location_preferences', 'from_place_id')) {
                $table->string('from_place_id')->nullable()->after('from_location');
            }
            if (! Schema::hasColumn('driver_location_preferences', 'from_bbox')) {
                $table->json('from_bbox')->nullable()->after('from_place_id');
            }
            if (! Schema::hasColumn('driver_location_preferences', 'from_geojson')) {
                $table->json('from_geojson')->nullable()->after('from_bbox');
            }
            if (! Schema::hasColumn('driver_location_preferences', 'to_place_id')) {
                $table->string('to_place_id')->nullable()->after('to_location');
            }
            if (! Schema::hasColumn('driver_location_preferences', 'to_bbox')) {
                $table->json('to_bbox')->nullable()->after('to_place_id');
            }
            if (! Schema::hasColumn('driver_location_preferences', 'to_geojson')) {
                $table->json('to_geojson')->nullable()->after('to_bbox');
            }
        });

        // Try adding spatial geometry columns, fall back to TEXT if not supported
        try {
            DB::statement('ALTER TABLE driver_location_preferences ADD COLUMN from_geom geometry(MULTIPOLYGON,4326) NULL');
        } catch (\Exception $e) {
            try {
                Schema::table('driver_location_preferences', function (Blueprint $table) {
                    if (! Schema::hasColumn('driver_location_preferences', 'from_geom')) {
                        $table->text('from_geom')->nullable()->after('from_geojson');
                    }
                });
            } catch (\Exception $e2) {
                // ignore
            }
        }

        try {
            DB::statement('ALTER TABLE driver_location_preferences ADD COLUMN to_geom geometry(MULTIPOLYGON,4326) NULL');
        } catch (\Exception $e) {
            try {
                Schema::table('driver_location_preferences', function (Blueprint $table) {
                    if (! Schema::hasColumn('driver_location_preferences', 'to_geom')) {
                        $table->text('to_geom')->nullable()->after('to_geojson');
                    }
                });
            } catch (\Exception $e2) {
                // ignore
            }
        }
    }

    public function down()
    {
        if (! Schema::hasTable('driver_location_preferences')) {
            return;
        }
        Schema::table('driver_location_preferences', function (Blueprint $table) {
            if (Schema::hasColumn('driver_location_preferences', 'from_place_id')) $table->dropColumn('from_place_id');
            if (Schema::hasColumn('driver_location_preferences', 'from_bbox')) $table->dropColumn('from_bbox');
            if (Schema::hasColumn('driver_location_preferences', 'from_geojson')) $table->dropColumn('from_geojson');
            if (Schema::hasColumn('driver_location_preferences', 'from_geom')) $table->dropColumn('from_geom');
            if (Schema::hasColumn('driver_location_preferences', 'to_place_id')) $table->dropColumn('to_place_id');
            if (Schema::hasColumn('driver_location_preferences', 'to_bbox')) $table->dropColumn('to_bbox');
            if (Schema::hasColumn('driver_location_preferences', 'to_geojson')) $table->dropColumn('to_geojson');
            if (Schema::hasColumn('driver_location_preferences', 'to_geom')) $table->dropColumn('to_geom');
        });
    }
}


