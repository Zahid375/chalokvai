<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\SavedCity;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;

class SavedCityController extends Controller
{
    // show list + create form
    public function index()
    {
        $cities = SavedCity::orderBy('name')->get();
        return view('admin.settings.saved_cities', compact('cities'));
    }

    // store via admin pick (expects name and optional place_id)
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'place_id' => 'nullable|string',
            'country' => 'nullable|string',
        ]);

        $name = $data['name'];

        // Use Nominatim to resolve polygon + bbox
        $query = $name . (!empty($data['country']) ? ', ' . $data['country'] : '');
        $resp = Http::withoutVerifying()->withHeaders(['User-Agent' => 'MyDriverApp/1.0'])->get('https://nominatim.openstreetmap.org/search', [
            'q' => $query,
            'format' => 'json',
            'polygon_geojson' => 1,
            'limit' => 1,
        ]);

        if (!$resp->ok() || empty($resp[0])) {
            return back()->with('error', 'Unable to resolve city boundary from Nominatim.')->withInput();
        }

        $item = $resp[0];
        $geojson = $item['geojson'] ?? null;
        $bbox = null;
        if (!empty($item['boundingbox']) && is_array($item['boundingbox'])) {
            // Nominatim boundingbox: [south, north, west, east] or [south, north, west, east]
            $bb = $item['boundingbox'];
            // Some responses give [south, north, west, east] in string form
            $sw = ['lat' => floatval($bb[0]), 'lng' => floatval($bb[2])];
            $ne = ['lat' => floatval($bb[1]), 'lng' => floatval($bb[3])];
            $bbox = ['sw' => $sw, 'ne' => $ne];
        }

        $city = SavedCity::create([
            'place_id' => $data['place_id'] ?? null,
            'name' => $name,
            'bbox' => $bbox,
            'geojson' => $geojson,
            'source' => 'nominatim',
        ]);

        // Note: geometry backfill is intentionally NOT performed automatically on save.
        // Use the "Backfill geom" action or the OSM Relation picker to import/persist geometry.

        return redirect()->route('admin.settings.saved-cities')->with('success', 'City saved.');
    }

    // Backfill geom for a single saved city (admin action)
    public function backfill($id)
    {
        $city = SavedCity::find($id);
        if (!$city) {
            return redirect()->back()->with('error', 'City not found.');
        }

        if (empty($city->geojson)) {
            return redirect()->back()->with('error', 'No geojson available for this city.');
        }

        $wkt = $this->geojsonToMultiPolygonWkt($city->geojson);
        if (!$wkt) {
            return redirect()->back()->with('error', 'Unable to convert GeoJSON to WKT.');
        }

        try {
            $pdo = DB::getPdo();
            $quoted = $pdo->quote($wkt);
            $sql = 'UPDATE saved_cities SET geom = ST_GeomFromText(' . $quoted . ', 4326) WHERE id = ?';
            DB::update($sql, [$city->id]);
            return redirect()->back()->with('success', 'Geom backfilled (spatial) for ' . $city->name);
        } catch (\Exception $e) {
            // fallback: persist WKT into a text column 'geom_wkt'
            try {
                if (! DB::getSchemaBuilder()->hasColumn('saved_cities', 'geom_wkt')) {
                    DB::statement('ALTER TABLE saved_cities ADD COLUMN geom_wkt TEXT NULL');
                }
                DB::update('UPDATE saved_cities SET geom_wkt = ? WHERE id = ?', [$wkt, $city->id]);
                return redirect()->back()->with('success', 'Geom backfilled to geom_wkt for ' . $city->name . ' (spatial functions unavailable)');
            } catch (\Exception $e2) {
                return redirect()->back()->with('error', 'Failed to persist geom: ' . $e2->getMessage());
            }
        }
    }

    /**
     * Return candidate OSM relations for a saved city (uses Nominatim search)
     */
    public function relationsCandidates($id)
    {
        $city = SavedCity::find($id);
        if (!$city) {
            return response()->json(['error' => 'City not found.'], 404);
        }

        $query = $city->name;
        try {
            $resp = Http::withoutVerifying()->withHeaders(['User-Agent' => 'MyDriverApp/1.0'])->get('https://nominatim.openstreetmap.org/search', [
                'q' => $query,
                'format' => 'json',
                'addressdetails' => 1,
                'limit' => 12,
            ]);
            if (!$resp->ok()) {
                return response()->json(['error' => 'Nominatim failed'], 500);
            }
            $items = $resp->json();
            $candidates = [];
            // Attempt to determine target country code for filtering
            $targetCountry = null;
            try {
                $locResp = Http::withoutVerifying()->withHeaders(['User-Agent' => 'MyDriverApp/1.0'])->get('https://nominatim.openstreetmap.org/search', [
                    'q' => $city->name,
                    'format' => 'json',
                    'addressdetails' => 1,
                    'limit' => 1,
                ]);
                if ($locResp->ok() && !empty($locResp[0]['address']['country_code'])) {
                    $targetCountry = strtolower($locResp[0]['address']['country_code']);
                }
            } catch (\Exception $_) {
                $targetCountry = null;
            }
            foreach ($items as $it) {
                // keep relation results and also non-relations (admin boundaries)
                $cand = [
                    'osm_id' => $it['osm_id'] ?? null,
                    'osm_type' => $it['osm_type'] ?? null,
                    'display_name' => $it['display_name'] ?? ($it['name'] ?? ''),
                    'class' => $it['class'] ?? null,
                    'type' => $it['type'] ?? null,
                    'boundingbox' => $it['boundingbox'] ?? null,
                    'importance' => $it['importance'] ?? null,
                    'extratags' => $it['extratags'] ?? null,
                    'address' => $it['address'] ?? null,
                ];
                // Filter by country if available
                if ($targetCountry && isset($cand['address']['country_code']) && strtolower($cand['address']['country_code']) !== $targetCountry) {
                    // skip candidate from different country
                } else {
                    $candidates[] = $cand;
                }
            }
            // If no relation candidates found, fallback to Overpass search by name for relations
            $hasRelation = collect($candidates)->contains(fn($c) => ($c['osm_type'] ?? '') === 'relation');
            if (!$hasRelation) {
                // build an Overpass query searching for relation with this name and boundary=administrative
                $nameEsc = addslashes($city->name);
                $overpassQ = '[out:json][timeout:25];relation["boundary"="administrative"]["name"="' . $nameEsc . '"];out tags bb;'; // include bounds
                try {
                    $ov = Http::withoutVerifying()->withHeaders(['User-Agent' => 'MyDriverApp/1.0'])->post('https://overpass-api.de/api/interpreter', ['data' => $overpassQ]);
                    if ($ov->ok()) {
                        $oj = $ov->json();
                        if (!empty($oj['elements']) && is_array($oj['elements'])) {
                            foreach ($oj['elements'] as $el) {
                                if (($el['type'] ?? '') === 'relation') {
                                    $candidates[] = [
                                        'osm_id' => $el['id'] ?? null,
                                        'osm_type' => 'relation',
                                        'display_name' => $el['tags']['name'] ?? ($el['tags']['name:en'] ?? ('Relation ' . ($el['id'] ?? ''))),
                                        'class' => $el['tags']['boundary'] ?? null,
                                        'type' => $el['tags']['admin_level'] ?? null,
                                        'boundingbox' => isset($el['bounds']) ? [$el['bounds']['minlat'],$el['bounds']['maxlat'],$el['bounds']['minlon'],$el['bounds']['maxlon']] : null,
                                        'importance' => null,
                                    ];
                                }
                            }
                        }
                    }
                } catch (\Exception $e) {
                    // ignore overpass failure
                }
            }
            // Apply admin_level filtering preference: prefer admin_level 6/7/8 if extratags provided
            $preferredLevels = ['4','6','7','8'];
            $filtered = collect($candidates)->filter(function($c) use ($preferredLevels) {
                $lvl = $c['extratags']['admin_level'] ?? ($c['type'] ?? null);
                if ($lvl && in_array((string)$lvl, $preferredLevels, true)) return true;
                // Always keep explicit relation types
                if (($c['osm_type'] ?? '') === 'relation') return true;
                return false;
            })->values()->all();
            // If filtering removed all candidates, fall back to original list
            if (count($filtered) === 0) $filtered = $candidates;
            return response()->json(['candidates' => $filtered]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to query Nominatim'], 500);
        }
    }

    /**
     * Return relation GeoJSON for preview (does not persist).
     * Query param: osm_id
     */
    public function relationGeojson(Request $request, $id)
    {
        $city = SavedCity::find($id);
        if (!$city) {
            return response()->json(['error' => 'City not found'], 404);
        }
        $osmId = intval($request->query('osm_id', 0));
        if ($osmId <= 0) {
            return response()->json(['error' => 'Invalid osm_id'], 400);
        }
        try {
            $resp = Http::withoutVerifying()->withHeaders(['User-Agent' => 'MyDriverApp/1.0'])->get('https://polygons.openstreetmap.fr/get_geojson.py', ['id' => $osmId]);
            $body = $resp->body();
            $geojson = json_decode($body, true);
            if (! $geojson) {
                // try Overpass fallback
                $overpassQ = '[out:json][timeout:25];relation(' . intval($osmId) . ');out geom;';
                $ov = Http::withoutVerifying()->withHeaders(['User-Agent' => 'MyDriverApp/1.0'])->post('https://overpass-api.de/api/interpreter', ['data' => $overpassQ]);
                if ($ov->ok()) {
                    $ovj = $ov->json();
                    $geojson = $this->overpassElementToGeojson($ovj);
                }
            }
            if (! $geojson) {
                return response()->json(['error' => 'Failed to fetch geojson for relation'], 500);
            }
            return response()->json(['geojson' => $geojson]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Exception: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Convert simple Overpass JSON elements into a GeoJSON FeatureCollection when possible.
     */
    private function overpassElementToGeojson($overpassJson)
    {
        if (empty($overpassJson['elements']) || !is_array($overpassJson['elements'])) return null;
        $features = [];
        foreach ($overpassJson['elements'] as $el) {
            if (!isset($el['type'])) continue;
            if ($el['type'] === 'relation' && isset($el['members'])) {
                // relation members with geometry may be complex; skip heavy conversion here
                // If Overpass returned a 'geometry' for the relation, try to build polygons from members
                if (isset($el['geometry']) && is_array($el['geometry'])) {
                    // build a polygon from the geometry points (might be simplistic)
                    $coords = array_map(function($p){ return [(float)$p['lon'], (float)$p['lat']]; }, $el['geometry']);
                    $features[] = [
                        'type' => 'Feature',
                        'properties' => $el['tags'] ?? [],
                        'geometry' => [
                            'type' => 'Polygon',
                            'coordinates' => [$coords],
                        ],
                    ];
                }
            } elseif (($el['type'] === 'way' || $el['type'] === 'node') && isset($el['geometry'])) {
                $coords = array_map(function($p){ return [(float)$p['lon'], (float)$p['lat']]; }, $el['geometry']);
                $features[] = [
                    'type' => 'Feature',
                    'properties' => $el['tags'] ?? [],
                    'geometry' => [
                        'type' => 'LineString',
                        'coordinates' => $coords,
                    ],
                ];
            }
        }
        if (empty($features)) return null;
        return [
            'type' => 'FeatureCollection',
            'features' => $features,
        ];
    }
    /**
     * Import relation GeoJSON (via polygons.openstreetmap.fr) and persist to saved city.
     * Expects POST { osm_id: 12345 }
     */
    public function importRelation(Request $request, $id)
    {
        $city = SavedCity::find($id);
        if (! $city) {
            return response()->json(['error' => 'City not found'], 404);
        }
        $data = $request->validate([
            'osm_id' => 'required|integer',
        ]);
        $osmId = intval($data['osm_id']);

        try {
            // polygons.openstreetmap.fr provides GeoJSON for a relation id
            $resp = Http::withoutVerifying()->withHeaders(['User-Agent' => 'MyDriverApp/1.0'])->get('https://polygons.openstreetmap.fr/get_geojson.py', [
                'id' => $osmId,
            ]);
            if (! $resp->ok()) {
                return response()->json(['error' => 'Failed to fetch relation GeoJSON'], 500);
            }
            $body = $resp->body();
            $geojson = json_decode($body, true);
            if (! $geojson || !isset($geojson['type'])) {
                return response()->json(['error' => 'Invalid GeoJSON returned'], 500);
            }

            // compute bbox if possible
            $bbox = $this->computeBboxFromGeojson($geojson);

            $city->update([
                'geojson' => $geojson,
                'bbox' => $bbox,
                'source' => 'osm-relation',
            ]);

            // Try to persist geometry using ST_GeomFromGeoJSON first (more robust), then fallback to WKT/ST_GeomFromText.
            if (!empty($geojson) && is_array($geojson)) {
                $pdo = DB::getPdo();
                $geojsonText = json_encode($geojson, JSON_UNESCAPED_SLASHES);
                try {
                    $quotedGeo = $pdo->quote($geojsonText);
                    // Try ST_GeomFromGeoJSON if available
                    DB::update('UPDATE saved_cities SET geom = ST_GeomFromGeoJSON(' . $quotedGeo . ') WHERE id = ?', [$city->id]);
                    DB::table('saved_city_import_logs')->insert([
                        'saved_city_id' => $city->id,
                        'osm_id' => $osmId,
                        'status' => 'success',
                        'attempts' => 1,
                        'error' => null,
                        'payload' => json_encode(['source' => 'polygons.openstreetmap.fr', 'method' => 'geojson']),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    return response()->json(['success' => true, 'msg' => 'Imported and persisted (spatial via GeoJSON).', 'bbox' => $bbox]);
                } catch (\Exception $e) {
                    // try WKT fallback
                    $wkt = $this->geojsonToMultiPolygonWkt($geojson);
                    if ($wkt) {
                        try {
                            $quoted = $pdo->quote($wkt);
                            DB::update('UPDATE saved_cities SET geom = ST_GeomFromText(' . $quoted . ', 4326) WHERE id = ?', [$city->id]);
                            DB::table('saved_city_import_logs')->insert([
                                'saved_city_id' => $city->id,
                                'osm_id' => $osmId,
                                'status' => 'success',
                                'attempts' => 1,
                                'error' => null,
                                'payload' => json_encode(['source' => 'polygons.openstreetmap.fr', 'method' => 'wkt']),
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                            return response()->json(['success' => true, 'msg' => 'Imported and persisted (spatial via WKT).', 'bbox' => $bbox]);
                        } catch (\Exception $e2) {
                            // fallback to storing WKT text
                            try {
                                if (! Schema::hasColumn('saved_cities', 'geom_wkt')) {
                                    DB::statement('ALTER TABLE saved_cities ADD COLUMN geom_wkt TEXT NULL');
                                }
                                DB::update('UPDATE saved_cities SET geom_wkt = ? WHERE id = ?', [$wkt, $city->id]);
                                DB::table('saved_city_import_logs')->insert([
                                    'saved_city_id' => $city->id,
                                    'osm_id' => $osmId,
                                    'status' => 'success',
                                    'attempts' => 1,
                                    'error' => 'persisted_as_wkt',
                                    'payload' => json_encode(['source' => 'polygons.openstreetmap.fr', 'method' => 'wkt_text']),
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);
                                return response()->json(['success' => true, 'msg' => 'Imported and persisted as WKT text (spatial functions unavailable).', 'bbox' => $bbox]);
                            } catch (\Exception $e3) {
                                try {
                                    DB::table('saved_city_import_logs')->insert([
                                        'saved_city_id' => $city->id,
                                        'osm_id' => $osmId,
                                        'status' => 'failed',
                                        'attempts' => 1,
                                        'error' => $e3->getMessage(),
                                        'payload' => json_encode(['wkt' => $wkt, 'geojson_source' => 'polygons.openstreetmap.fr']),
                                        'created_at' => now(),
                                        'updated_at' => now(),
                                    ]);
                                } catch (\Exception $_) { Log::error('Failed to write saved_city_import_logs: ' . $_->getMessage()); }
                                return response()->json(['error' => 'Failed to persist geometry: ' . $e3->getMessage()], 500);
                            }
                        }
                    } else {
                        return response()->json(['error' => 'Unable to convert GeoJSON to WKT.'], 500);
                    }
                }
            }

            return response()->json(['error' => 'No geojson to import'], 400);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Exception: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Show import logs (admin)
     */
    public function importLogs(Request $request)
    {
        $query = DB::table('saved_city_import_logs')->orderByDesc('created_at');
        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }
        $logs = $query->paginate(25);
        // load saved city names
        $savedCityIds = collect($logs->items())->pluck('saved_city_id')->filter()->all();
        $cities = [];
        if (!empty($savedCityIds)) {
            $rows = DB::table('saved_cities')->whereIn('id', $savedCityIds)->select('id', 'name')->get();
            foreach ($rows as $r) $cities[$r->id] = $r->name;
        }
        return view('admin.settings.saved_city_import_logs', compact('logs', 'cities'));
    }

    /**
     * Retry an import log entry by re-running importRelation for the saved city/osm id.
     */
    public function retryImportLog(Request $request, $id)
    {
        $log = DB::table('saved_city_import_logs')->where('id', $id)->first();
        if (! $log) return response()->json(['error' => 'Log not found'], 404);
        if (! $log->saved_city_id || ! $log->osm_id) {
            return response()->json(['error' => 'Missing saved_city_id or osm_id on log'], 400);
        }
        // Call importRelation programmatically
        try {
            $fakeRequest = new Request(['osm_id' => $log->osm_id]);
            $resp = $this->importRelation($fakeRequest, $log->saved_city_id);
            // importRelation returns a JsonResponse; return it directly
            return $resp;
        } catch (\Exception $e) {
            return response()->json(['error' => 'Retry failed: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Bulk backfill missing geom for saved cities.
     * Processes cities without geom, tries using existing geojson, else tries Nominatim by name/place_id.
     */
    public function backfillAll(Request $request)
    {
        $rows = DB::table('saved_cities')
            ->where(function($q){
                $q->whereNull('geom')->orWhereRaw('ST_IsEmpty(geom) = 1');
            })
            ->get();

        $summary = ['total' => $rows->count(), 'processed' => 0, 'success' => 0, 'failed' => 0, 'errors' => []];
        foreach ($rows as $r) {
            $summary['processed']++;
            $city = SavedCity::find($r->id);
            try {
                // Prefer using existing geojson
                if (!empty($city->geojson)) {
                    $fakeReq = new Request(['osm_id' => null]);
                    // call import logic path: attempt ST_GeomFromGeoJSON, then WKT fallback
                    $geojson = $city->geojson;
                    $pdo = DB::getPdo();
                    $geojsonText = json_encode($geojson, JSON_UNESCAPED_SLASHES);
                    try {
                        $quotedGeo = $pdo->quote($geojsonText);
                        DB::update('UPDATE saved_cities SET geom = ST_GeomFromGeoJSON(' . $quotedGeo . ') WHERE id = ?', [$city->id]);
                        DB::table('saved_city_import_logs')->insert([
                            'saved_city_id' => $city->id,
                            'osm_id' => null,
                            'status' => 'success',
                            'attempts' => 1,
                            'error' => null,
                            'payload' => json_encode(['method' => 'geojson_backfill']),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        $summary['success']++;
                        continue;
                    } catch (\Exception $e) {
                        // try WKT fallback
                        $wkt = $this->geojsonToMultiPolygonWkt($geojson);
                        if ($wkt) {
                            try {
                                $quoted = $pdo->quote($wkt);
                                DB::update('UPDATE saved_cities SET geom = ST_GeomFromText(' . $quoted . ', 4326) WHERE id = ?', [$city->id]);
                                DB::table('saved_city_import_logs')->insert([
                                    'saved_city_id' => $city->id,
                                    'osm_id' => null,
                                    'status' => 'success',
                                    'attempts' => 1,
                                    'error' => null,
                                    'payload' => json_encode(['method' => 'wkt_backfill']),
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);
                                $summary['success']++;
                                continue;
                            } catch (\Exception $e2) {
                                // record and continue
                                DB::table('saved_city_import_logs')->insert([
                                    'saved_city_id' => $city->id,
                                    'osm_id' => null,
                                    'status' => 'failed',
                                    'attempts' => 1,
                                    'error' => $e2->getMessage(),
                                    'payload' => json_encode(['method' => 'wkt_backfill_error']),
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);
                                $summary['failed']++;
                                $summary['errors'][] = ['id' => $city->id, 'error' => $e2->getMessage()];
                                continue;
                            }
                        } else {
                            $summary['failed']++;
                            $summary['errors'][] = ['id' => $city->id, 'error' => 'Unable to convert geojson to WKT'];
                            DB::table('saved_city_import_logs')->insert([
                                'saved_city_id' => $city->id,
                                'osm_id' => null,
                                'status' => 'failed',
                                'attempts' => 1,
                                'error' => 'Unable to convert geojson to WKT',
                                'payload' => json_encode(['method' => 'geojson_to_wkt']),
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                            continue;
                        }
                    }
                }

                // If no geojson, try to resolve via Nominatim using place_id or name
                $query = $city->name;
                if (!empty($city->place_id)) {
                    // prefer place_id search
                    $query = $city->name;
                }
                $resp = Http::withoutVerifying()->withHeaders(['User-Agent' => 'MyDriverApp/1.0'])->get('https://nominatim.openstreetmap.org/search', [
                    'q' => $query,
                    'format' => 'json',
                    'polygon_geojson' => 1,
                    'addressdetails' => 0,
                    'limit' => 1,
                ]);
                if ($resp->ok() && !empty($resp[0]['geojson'])) {
                    $geo = $resp[0]['geojson'];
                    $city->geojson = $geo;
                    $city->save();
                    // attempt to persist via ST_GeomFromGeoJSON
                    try {
                        $pdo = DB::getPdo();
                        $geojsonText = json_encode($geo, JSON_UNESCAPED_SLASHES);
                        $quotedGeo = $pdo->quote($geojsonText);
                        DB::update('UPDATE saved_cities SET geom = ST_GeomFromGeoJSON(' . $quotedGeo . ') WHERE id = ?', [$city->id]);
                        DB::table('saved_city_import_logs')->insert([
                            'saved_city_id' => $city->id,
                            'osm_id' => $resp[0]['osm_id'] ?? null,
                            'status' => 'success',
                            'attempts' => 1,
                            'error' => null,
                            'payload' => json_encode(['method' => 'nominatim_backfill']),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        $summary['success']++;
                        continue;
                    } catch (\Exception $e) {
                        $summary['failed']++;
                        $summary['errors'][] = ['id' => $city->id, 'error' => $e->getMessage()];
                        DB::table('saved_city_import_logs')->insert([
                            'saved_city_id' => $city->id,
                            'osm_id' => $resp[0]['osm_id'] ?? null,
                            'status' => 'failed',
                            'attempts' => 1,
                            'error' => $e->getMessage(),
                            'payload' => json_encode(['method' => 'nominatim_backfill_error']),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        continue;
                    }
                } else {
                    $summary['failed']++;
                    $summary['errors'][] = ['id' => $city->id, 'error' => 'No geojson from Nominatim'];
                    DB::table('saved_city_import_logs')->insert([
                        'saved_city_id' => $city->id,
                        'osm_id' => null,
                        'status' => 'failed',
                        'attempts' => 1,
                        'error' => 'No geojson from Nominatim',
                        'payload' => json_encode(['method' => 'nominatim_no_geojson']),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    continue;
                }
            } catch (\Exception $e) {
                $summary['failed']++;
                $summary['errors'][] = ['id' => $city->id, 'error' => $e->getMessage()];
                DB::table('saved_city_import_logs')->insert([
                    'saved_city_id' => $city->id,
                    'osm_id' => null,
                    'status' => 'failed',
                    'attempts' => 1,
                    'error' => $e->getMessage(),
                    'payload' => json_encode(['method' => 'bulk_backfill_exception']),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        return response()->json($summary);
    }

    private function computeBboxFromGeojson($geojson)
    {
        $minLat = 1e9; $minLng = 1e9; $maxLat = -1e9; $maxLng = -1e9;
        $update = function($lng, $lat) use (&$minLat,&$minLng,&$maxLat,&$maxLng){
            if ($lat < $minLat) $minLat = $lat;
            if ($lat > $maxLat) $maxLat = $lat;
            if ($lng < $minLng) $minLng = $lng;
            if ($lng > $maxLng) $maxLng = $lng;
        };

        $walk = function($coords) use (&$walk,&$update) {
            if (!is_array($coords)) return;
            // coords can be nested arrays
            if (isset($coords[0]) && is_numeric($coords[0]) && isset($coords[1]) && is_numeric($coords[1])) {
                // single point [lng, lat]
                $update($coords[0], $coords[1]);
                return;
            }
            foreach ($coords as $c) {
                $walk($c);
            }
        };

        if (isset($geojson['type']) && isset($geojson['coordinates'])) {
            $walk($geojson['coordinates']);
        } elseif (isset($geojson['features']) && is_array($geojson['features'])) {
            foreach ($geojson['features'] as $f) {
                if (isset($f['geometry']['coordinates'])) $walk($f['geometry']['coordinates']);
            }
        }

        if ($minLat > $maxLat || $minLng > $maxLng) {
            return null;
        }
        return [
            'sw' => ['lat' => $minLat, 'lng' => $minLng],
            'ne' => ['lat' => $maxLat, 'lng' => $maxLng],
        ];
    }

    // Delete a saved city and its geometry
    public function destroy($id)
    {
        $city = SavedCity::find($id);
        if (! $city) {
            return redirect()->back()->with('error', 'Saved city not found.');
        }

        try {
            $city->delete();
            return redirect()->route('admin.settings.saved-cities')->with('success', 'Saved city deleted.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete saved city: ' . $e->getMessage());
        }
    }

    /**
     * Convert GeoJSON (Polygon or MultiPolygon) to WKT MULTIPOLYGON string.
     * Returns WKT string or null on failure.
     */
    private function geojsonToMultiPolygonWkt($geojson)
    {
        if (!isset($geojson['type'])) {
            return null;
        }

        // Normalize Feature / FeatureCollection wrappers
        $type = $geojson['type'];
        if ($type === 'Feature' && isset($geojson['geometry'])) {
            $geojson = $geojson['geometry'];
            $type = $geojson['type'] ?? null;
        } elseif ($type === 'FeatureCollection' && isset($geojson['features']) && is_array($geojson['features'])) {
            // Try to collect polygon geometries from features
            $polygons = [];
            foreach ($geojson['features'] as $feature) {
                if (!isset($feature['geometry'])) {
                    continue;
                }
                $extracted = $this->extractPolygonsFromGeometry($feature['geometry']);
                if ($extracted) {
                    $polygons = array_merge($polygons, $extracted);
                }
            }
            if (count($polygons) === 0) {
                return null;
            }
            return $this->buildMultiPolygonWktFromPolygons($polygons);
        }

        // For plain geometry objects or GeometryCollection
        $polygons = $this->extractPolygonsFromGeometry($geojson);
        if (!$polygons || count($polygons) === 0) {
            return null;
        }

        return $this->buildMultiPolygonWktFromPolygons($polygons);
    }

    /**
     * Given a GeoJSON geometry block, return an array of polygons (each polygon = array of rings).
     * Supports Polygon, MultiPolygon and GeometryCollection.
     */
    private function extractPolygonsFromGeometry($geometry)
    {
        if (!isset($geometry['type'])) {
            return null;
        }
        $type = $geometry['type'];
        $polygons = [];
        if ($type === 'Polygon' && isset($geometry['coordinates'])) {
            $polygons[] = $geometry['coordinates'];
        } elseif ($type === 'MultiPolygon' && isset($geometry['coordinates'])) {
            foreach ($geometry['coordinates'] as $poly) {
                $polygons[] = $poly;
            }
        } elseif ($type === 'GeometryCollection' && isset($geometry['geometries']) && is_array($geometry['geometries'])) {
            foreach ($geometry['geometries'] as $g) {
                $ex = $this->extractPolygonsFromGeometry($g);
                if ($ex) $polygons = array_merge($polygons, $ex);
            }
        } else {
            // Unsupported geometry type (Point / LineString) - no polygon to extract
            return null;
        }
        return $polygons;
    }

    private function buildMultiPolygonWktFromPolygons(array $polygons)
    {
        $parts = [];
        foreach ($polygons as $polygon) {
            // polygon is an array of rings; each ring is array of [lng, lat]
            $ringParts = [];
            foreach ($polygon as $ring) {
                // Ensure ring is an array of points
                if (!is_array($ring) || count($ring) === 0) {
                    continue;
                }
                // Ensure the ring is closed (first point == last point). If not, append first point.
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
                    // GeoJSON coordinates are [lng, lat]
                    $x = isset($pt[0]) ? (float)$pt[0] : 0.0;
                    $y = isset($pt[1]) ? (float)$pt[1] : 0.0;
                    $pts[] = sprintf('%.6f %.6f', $x, $y);
                }
                if (count($pts) > 0) {
                    $ringParts[] = '(' . implode(', ', $pts) . ')';
                }
            }
            if (count($ringParts) > 0) {
                $parts[] = '(' . implode(', ', $ringParts) . ')';
            }
        }
        if (count($parts) === 0) {
            return null;
        }
        return 'MULTIPOLYGON(' . implode(', ', $parts) . ')';
    }
}


