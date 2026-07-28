<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Running spatial function tests\n";

try {
    $res = DB::select("SELECT ST_AsText(ST_GeomFromText('POINT(90 24)',4326)) as wkt");
    echo "POINT test: "; print_r($res); echo "\n";
} catch (Exception $e) {
    echo "POINT test error: " . $e->getMessage() . "\n";
}

try {
    $mp = "MULTIPOLYGON(((90.009927 24.0156,90.011279 24.016776,90.009927 24.0156)))";
    $res2 = DB::select("SELECT ST_AsText(ST_GeomFromText(?,4326)) as wkt", [$mp]);
    echo "MULTIPOLYGON test: "; print_r($res2); echo "\n";
} catch (Exception $e) {
    echo "MULTIPOLYGON test error: " . $e->getMessage() . "\n";
}

try {
    // Test directly with the large WKT (first and last point duplicated to close ring)
    $large = "MULTIPOLYGON(((89.8810231 25.02338,89.8810272 25.0228443,89.8843307 25.0215511,89.8810231 25.02338)))";
    $res3 = DB::select("SELECT ST_AsText(ST_GeomFromText(?,4326)) as wkt", [$large]);
    echo "LARGE MULTIPOLYGON test: "; print_r($res3); echo "\n";
} catch (Exception $e) {
    echo "LARGE MULTIPOLYGON test error: " . $e->getMessage() . "\n";
}

echo "Done.\n";


