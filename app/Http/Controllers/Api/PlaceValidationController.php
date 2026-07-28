<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SavedCity;

class PlaceValidationController extends Controller
{
    /**
     * Validate a lat/lng against saved city boundaries.
     * Expects JSON body or form data with `lat` and `lng`.
     * Returns: { inside: bool, city: string|null, city_id: int|null }
     */
    public function validate(Request $request)
    {
        $data = $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        $lat = floatval($data['lat']);
        $lng = floatval($data['lng']);

        // Iterate saved cities - check bbox first (fast), then geojson (accurate)
        $cities = SavedCity::orderBy('name')->get();

        foreach ($cities as $city) {
            $bbox = $city->bbox;
            if (is_array($bbox) && isset($bbox['sw'], $bbox['ne'])) {
                $sw = $bbox['sw'];
                $ne = $bbox['ne'];
                if ($lat >= min($sw['lat'], $ne['lat']) && $lat <= max($sw['lat'], $ne['lat'])
                    && $lng >= min($sw['lng'], $ne['lng']) && $lng <= max($sw['lng'], $ne['lng'])) {
                    // inside bbox; if geojson exists, run point-in-polygon for accuracy
                    $geo = $city->geojson;
                    if (is_array($geo) && isset($geo['type'], $geo['coordinates'])) {
                        if ($this->pointInGeoJson($lng, $lat, $geo)) {
                            return response()->json(['inside' => true, 'city' => $city->name, 'city_id' => $city->id]);
                        } else {
                            // inside bbox but not inside polygon -> treat as outside for this city
                            continue;
                        }
                    } else {
                        // No polygon; accept bbox membership
                        return response()->json(['inside' => true, 'city' => $city->name, 'city_id' => $city->id]);
                    }
                }
            }
        }

        return response()->json(['inside' => false, 'city' => null, 'city_id' => null]);
    }

    /**
     * Check if point (lng,lat) is inside GeoJSON Polygon or MultiPolygon.
     */
    protected function pointInGeoJson(float $lng, float $lat, array $geo): bool
    {
        $type = $geo['type'] ?? null;
        $coords = $geo['coordinates'] ?? null;
        if (!$type || !$coords) return false;

        if ($type === 'Polygon') {
            return $this->pointInPolygonRings($lng, $lat, $coords);
        }
        if ($type === 'MultiPolygon') {
            foreach ($coords as $poly) {
                if ($this->pointInPolygonRings($lng, $lat, $poly)) return true;
            }
        }
        return false;
    }

    /**
     * $rings is array of linear rings: [ [ [lng,lat], ... ], [hole], ... ]
     */
    protected function pointInPolygonRings(float $lng, float $lat, array $rings): bool
    {
        if (empty($rings) || !is_array($rings[0])) return false;
        // First ring is outer ring
        $outer = $rings[0];
        if (!$this->pointInRing($lng, $lat, $outer)) return false;
        // If inside outer, ensure not inside any hole
        for ($i = 1; $i < count($rings); $i++) {
            if ($this->pointInRing($lng, $lat, $rings[$i])) {
                return false;
            }
        }
        return true;
    }

    /**
     * Ray-casting algorithm for a single ring.
     * $ring is array of [lng, lat]
     */
    protected function pointInRing(float $x, float $y, array $ring): bool
    {
        $inside = false;
        $j = count($ring) - 1;
        for ($i = 0; $i < count($ring); $i++) {
            $xi = floatval($ring[$i][0]);
            $yi = floatval($ring[$i][1]);
            $xj = floatval($ring[$j][0]);
            $yj = floatval($ring[$j][1]);

            $intersect = (($yi > $y) !== ($yj > $y))
                && ($x < ($xj - $xi) * ($y - $yi) / ($yj - $yi + 0.0) + $xi);
            if ($intersect) $inside = !$inside;
            $j = $i;
        }
        return $inside;
    }
}


