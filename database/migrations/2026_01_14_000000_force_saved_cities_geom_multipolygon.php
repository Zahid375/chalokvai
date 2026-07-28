<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Attempt to alter the geom column to MULTIPOLYGON with SRID 4326.
        try {
            // Some MySQL setups may require dropping spatial index first; use a safe MODIFY.
            DB::statement('ALTER TABLE saved_cities MODIFY COLUMN geom geometry(MULTIPOLYGON,4326) NULL');
        } catch (\Exception $e) {
            // ignore alteration failure; we'll attempt backfill where possible
        }

        // Backfill existing rows: try to convert geojson -> geom using ST_GeomFromGeoJSON,
        // fallback to ST_GeomFromText if necessary.
        try {
            $rows = DB::select('SELECT id, geojson, geom_wkt FROM saved_cities WHERE (geom IS NULL OR ST_IsEmpty(geom) = 1) AND (geojson IS NOT NULL OR geom_wkt IS NOT NULL)');
            $pdo = DB::getPdo();
            foreach ($rows as $r) {
                $id = intval($r->id);
                $geojson = $r->geojson ?? null;
                $wkt = $r->geom_wkt ?? null;
                if ($geojson) {
                    $geojsonText = json_encode($geojson, JSON_UNESCAPED_SLASHES);
                    try {
                        $quoted = $pdo->quote($geojsonText);
                        DB::statement("UPDATE saved_cities SET geom = ST_GeomFromGeoJSON($quoted) WHERE id = {$id}");
                        continue;
                    } catch (\Exception $_) {
                        // fallback to WKT below
                    }
                }
                if ($wkt) {
                    try {
                        $quotedWkt = $pdo->quote($wkt);
                        DB::statement("UPDATE saved_cities SET geom = ST_GeomFromText($quotedWkt, 4326) WHERE id = {$id}");
                    } catch (\Exception $_) {
                        // ignore
                    }
                }
            }
        } catch (\Exception $e) {
            // ignore any backfill errors
        }
    }

    public function down()
    {
        // Can't safely revert geom column alteration
    }
};


