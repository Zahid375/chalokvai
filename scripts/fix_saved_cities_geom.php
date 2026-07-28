<?php
// Quick script to make saved_cities.geom nullable and handle spatial index.
use Illuminate\Support\Facades\DB;

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Running geom fix script\n";
try {
    DB::statement('ALTER TABLE saved_cities DROP INDEX saved_cities_geom_spatial_index');
    echo "Dropped spatial index\n";
} catch (Throwable $e) {
    echo "Drop spatial index failed: " . $e->getMessage() . "\n";
}

try {
    DB::statement('ALTER TABLE saved_cities MODIFY COLUMN geom geometry NULL');
    echo "Modified geom to NULL geometry\n";
} catch (Throwable $e) {
    echo "Modify geom to geometry NULL failed: " . $e->getMessage() . "\n";
    try {
        DB::statement('ALTER TABLE saved_cities MODIFY COLUMN geom TEXT NULL');
        echo "Modified geom to TEXT NULL\n";
    } catch (Throwable $e2) {
        echo "Modify geom to TEXT NULL failed: " . $e2->getMessage() . "\n";
    }
}

// Try to recreate spatial index (best-effort)
try {
    DB::statement('ALTER TABLE saved_cities ADD SPATIAL INDEX saved_cities_geom_spatial_index (geom)');
    echo "Recreated spatial index\n";
} catch (Throwable $e) {
    echo "Recreate spatial index failed: " . $e->getMessage() . "\n";
}

echo "Done.\n";


