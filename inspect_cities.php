<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\SavedCity;

$cities = SavedCity::all();
foreach ($cities as $city) {
    echo "ID: {$city->id}, Name: {$city->name}\n";
    echo "Has BBox: " . (is_array($city->bbox) ? 'Yes' : 'No') . "\n";
    echo "Has GeoJSON: " . (is_array($city->geojson) ? 'Yes' : 'No') . "\n";

    // Test Mirpur 10: 23.8069, 90.3687
    $lat = 23.8069;
    $lng = 90.3687;

    $validator = new \App\Http\Controllers\Api\PlaceValidationController();
    // We need to use reflection or just copy the logic since it's protected
    $isInside = false;
    $bbox = $city->bbox;
    if (is_array($bbox) && isset($bbox['sw'], $bbox['ne'])) {
        $sw = $bbox['sw'];
        $ne = $bbox['ne'];
        if (
            $lat >= min($sw['lat'], $ne['lat']) && $lat <= max($sw['lat'], $ne['lat'])
            && $lng >= min($sw['lng'], $ne['lng']) && $lng <= max($sw['lng'], $ne['lng'])
        ) {
            echo "Inside BBox! Checking GeoJSON...\n";
            $request = new \Illuminate\Http\Request(['lat' => $lat, 'lng' => $lng]);
            $response = $validator->validate($request);
            $json = json_decode($response->getContent(), true);
            $isInside = $json['inside'];
        } else {
            echo "Outside BBox.\n";
            echo "BBox SW: {$sw['lat']}, {$sw['lng']}, NE: {$ne['lat']}, {$ne['lng']}\n";
        }
    }

    echo "Result for Mirpur 10: " . ($isInside ? "INSIDE" : "OUTSIDE") . "\n";
    echo "-------------------\n";
    if ($city->geojson) {
        echo "GeoJSON Type: " . ($city->geojson['type'] ?? 'Unknown') . "\n";
        if ($city->geojson['type'] === 'Polygon') {
            echo "Polygon Points: " . count($city->geojson['coordinates'][0]) . "\n";
        }
    }
    echo "-------------------\n";
}
