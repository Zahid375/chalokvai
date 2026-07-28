<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\DriverLocationPreference;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class DriverLocationController extends Controller
{
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'driver_id' => 'required|exists:users,id',
            'from_location' => 'required|string|max:255',
            'to_location' => 'required|string|max:255',
            'priority' => 'required|in:High,Medium,Low',
            'from_place_id' => 'nullable|string',
            'from_lat' => 'nullable|numeric',
            'from_lng' => 'nullable|numeric',
            'to_place_id' => 'nullable|string',
            'to_lat' => 'nullable|numeric',
            'to_lng' => 'nullable|numeric',
        ]);

        $location = DriverLocationPreference::findOrFail($id);
        $location->update($validated);

        // Attempt to resolve and store geojson/bbox/geom for from/to
        $this->resolveAndStoreLocationGeometry($location, 'from', $request);
        $this->resolveAndStoreLocationGeometry($location, 'to', $request);

        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        $location = DriverLocationPreference::findOrFail($id);
        $location->delete();
        return response()->json(['success' => true]);
    }
    public function index()
    {
        $locations = DriverLocationPreference::with('driver')
            ->orderByDesc('created_at')
            ->get();
        return view('admin.driver-locations.index', compact('locations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'driver_id' => 'required|exists:users,id',
            'from_location' => 'required|string|max:255',
            'to_location' => 'required|string|max:255',
            'priority' => 'required|in:High,Medium,Low',
            'from_place_id' => 'nullable|string',
            'from_lat' => 'nullable|numeric',
            'from_lng' => 'nullable|numeric',
            'to_place_id' => 'nullable|string',
            'to_lat' => 'nullable|numeric',
            'to_lng' => 'nullable|numeric',
        ]);

        $location = DriverLocationPreference::create($validated);

        // Resolve and store geometry for both points
        $this->resolveAndStoreLocationGeometry($location, 'from', $request);
        $this->resolveAndStoreLocationGeometry($location, 'to', $request);

        return response()->json(['success' => true]);
    }

    /**
     * Resolve geom/bbox/geojson for a given location side (from|to) using Nominatim reverse lookup.
     */
    private function resolveAndStoreLocationGeometry(DriverLocationPreference $location, string $side, Request $request)
    {
        $lat = $request->input("{$side}_lat");
        $lng = $request->input("{$side}_lng");
        $placeId = $request->input("{$side}_place_id");

        if (empty($lat) || empty($lng)) {
            return;
        }

        try {
            $resp = Http::withoutVerifying()->withHeaders(['User-Agent' => 'MyDriverApp/1.0'])->get('https://nominatim.openstreetmap.org/reverse', [
                'lat' => $lat,
                'lon' => $lng,
                'format' => 'json',
                'polygon_geojson' => 1,
            ]);

            if ($resp->ok()) {
                $item = $resp->json();
                $geojson = $item['geojson'] ?? null;
                $bbox = null;
                if (!empty($item['boundingbox']) && is_array($item['boundingbox'])) {
                    $bb = $item['boundingbox'];
                    $sw = ['lat' => floatval($bb[0]), 'lng' => floatval($bb[2])];
                    $ne = ['lat' => floatval($bb[1]), 'lng' => floatval($bb[3])];
                    $bbox = ['sw' => $sw, 'ne' => $ne];
                }

                $update = [
                    "{$side}_place_id" => $placeId ?? null,
                    "{$side}_bbox" => $bbox,
                    "{$side}_geojson" => $geojson,
                ];
                $location->update($update);

                if (!empty($geojson) && is_array($geojson)) {
                    $wkt = $this->geojsonToMultiPolygonWkt($geojson);
                    if ($wkt) {
                        try {
                            $pdo = DB::getPdo();
                            $quoted = $pdo->quote($wkt);
                            $sql = "UPDATE driver_location_preferences SET {$side}_geom = ST_GeomFromText(" . $quoted . ", 4326) WHERE id = ?";
                            DB::update($sql, [$location->id]);
                        } catch (\Exception $e) {
                            // fallback to storing WKT text in the column if spatial fails
                            try {
                                DB::update("UPDATE driver_location_preferences SET {$side}_geom = ? WHERE id = ?", [$wkt, $location->id]);
                            } catch (\Exception $e2) {
                                // ignore
                            }
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            // ignore network/resolve errors
        }
    }

    /**
     * Convert GeoJSON (Polygon or MultiPolygon) to WKT MULTIPOLYGON string.
     */
    private function geojsonToMultiPolygonWkt($geojson)
    {
        if (!isset($geojson['type']) || !isset($geojson['coordinates'])) {
            return null;
        }
        $type = $geojson['type'];
        $coords = $geojson['coordinates'];
        $polygons = [];
        if ($type === 'Polygon') {
            $polygons[] = $coords;
        } elseif ($type === 'MultiPolygon') {
            $polygons = $coords;
        } else {
            return null;
        }
        $parts = [];
        foreach ($polygons as $polygon) {
            $ringParts = [];
            foreach ($polygon as $ring) {
                // ensure closed
                if (count($ring) > 0) {
                    $firstPt = $ring[0];
                    $lastPt = $ring[count($ring) - 1];
                    $firstX = isset($firstPt[0]) ? (float)$firstPt[0] : 0.0;
                    $firstY = isset($firstPt[1]) ? (float)$firstPt[1] : 0.0;
                    $lastX = isset($lastPt[0]) ? (float)$lastPt[0] : 0.0;
                    $lastY = isset($lastPt[1]) ? (float)$lastPt[1] : 0.0;
                    if (abs($firstX - $lastX) > 0.0000001 || abs($firstY - $lastY) > 0.0000001) {
                        $ring[] = $firstPt;
                    }
                }
                $pts = [];
                foreach ($ring as $pt) {
                    $x = isset($pt[0]) ? (float)$pt[0] : 0.0;
                    $y = isset($pt[1]) ? (float)$pt[1] : 0.0;
                    $pts[] = sprintf('%.6f %.6f', $x, $y);
                }
                $ringParts[] = '(' . implode(', ', $pts) . ')';
            }
            $parts[] = '(' . implode(', ', $ringParts) . ')';
        }
        return 'MULTIPOLYGON(' . implode(', ', $parts) . ')';
    }

    public function getActiveDrivers()
    {
        $drivers = User::where('role', 'driver')->where('status', 'active')->select('id', 'name')->get();
        return response()->json($drivers);
    }
}
