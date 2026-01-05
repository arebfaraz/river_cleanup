<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GarbageLevelController extends Controller
{
    private string $usgsUrl = 'https://waterservices.usgs.gov/nwis/iv/';

    private array $params = [
        'discharge'   => '00060',
        'turbidity'   => '00076',
        'gage_height' => '00065',
        'rainfall'    => '00045',
    ];

    private function normalize(?float $value, float $max): float
    {
        if ($value === null) return 0;
        return min(($value / $max) * 100, 100);
    }

    private function garbageLevel(float $index): string
    {
        return match (true) {
            $index < 30 => 'LOW',
            $index < 60 => 'MEDIUM',
            default     => 'HIGH',
        };
    }

    public function index()
    {
        return view('river-garbage');
    }

    public function showView(Request $request)
    {
        $request->validate([
            'site_id' => 'required|string'
        ]);

        $response = Http::timeout(20)->get($this->usgsUrl, [
            'sites'       => $request->site_id,
            'parameterCd' => implode(',', $this->params),
            'format'      => 'json',
        ]);

        if (!$response->successful()) {
            return back()->withErrors('Unable to fetch river data.');
        }

        $timeSeries = $response->json('value.timeSeries', []);
        $values = [];

        foreach ($timeSeries as $series) {
            $code = $series['variable']['variableCode'][0]['value'] ?? null;
            $latest = collect($series['values'][0]['value'] ?? [])
                ->last()['value'] ?? null;

            $values[$code] = is_numeric($latest) ? (float)$latest : null;
        }

        $garbageIndex = round(
            ($this->normalize($values['00060'] ?? null, 50000) * 0.5) +
                ($this->normalize($values['00076'] ?? null, 300) * 0.3) +
                ($this->normalize($values['00065'] ?? null, 30) * 0.15) +
                ($this->normalize($values['00045'] ?? null, 5) * 0.05),
            2
        );

        return view('river-garbage', [
            'site_id' => $request->site_id,
            'inputs' => [
                'discharge' => $values['00060'] ?? null,
                'turbidity' => $values['00076'] ?? null,
                'gage'      => $values['00065'] ?? null,
                'rain'      => $values['00045'] ?? null,
            ],
            'garbage_index' => $garbageIndex,
            'garbage_level' => $this->garbageLevel($garbageIndex),
        ]);
    }

    public function nearestRiver(Request $request)
    {
        $request->validate([
            'lat' => 'required',
            'lng' => 'required',
        ]);

        $response = Http::get('https://waterservices.usgs.gov/nwis/site/', [
            'format'   => 'json',
            'latitude' => $request->lat,
            'longitude' => $request->lng,
            'radius'   => 50,
        ]);

        if (!$response->successful()) {
            return response()->json(['error' => 'USGS lookup failed'], 500);
        }

        $sites = $response->json('value.timeSeries', []);

        if (empty($sites)) {
            return response()->json(['error' => 'No river found nearby'], 404);
        }

        $site = $sites[0];

        return response()->json([
            'site_id' => $site['sourceInfo']['siteCode'][0]['value'],
            'name'    => $site['sourceInfo']['siteName'],
        ]);
    }

    public function getStations(Request $request)
    {
        $request->validate([
            'minLat' => 'required|numeric',
            'maxLat' => 'required|numeric',
            'minLng' => 'required|numeric',
            'maxLng' => 'required|numeric',
        ]);

        // Build bounding box from map bounds
        $bBox = sprintf(
            '%f,%f,%f,%f',
            $request->minLng,  // West
            $request->minLat,  // South
            $request->maxLng,  // East
            $request->maxLat   // North
        );

        // Use the IV (instantaneous values) endpoint to get active monitoring stations
        $response = Http::timeout(20)->get($this->usgsUrl, [
            'format'      => 'json',
            'bBox'        => $bBox,
            'parameterCd' => '00060', // Get stations with discharge data
            'siteStatus'  => 'active',
        ]);

        if (!$response->successful()) {
            return response()->json(['error' => 'Unable to fetch stations']);
        }

        $timeSeries = $response->json('value.timeSeries', []);
        $stations = [];
        $seenSites = [];

        foreach ($timeSeries as $series) {
            $sourceInfo = $series['sourceInfo'] ?? null;
            if ($sourceInfo) {
                $siteCode = $sourceInfo['siteCode'][0]['value'] ?? null;

                // Avoid duplicate stations
                if ($siteCode && !isset($seenSites[$siteCode])) {
                    $seenSites[$siteCode] = true;

                    $lat = $sourceInfo['geoLocation']['geogLocation']['latitude'] ?? null;
                    $lng = $sourceInfo['geoLocation']['geogLocation']['longitude'] ?? null;

                    if ($lat && $lng) {
                        $stations[] = [
                            'site_id' => $siteCode,
                            'name'    => $sourceInfo['siteName'] ?? 'Unknown',
                            'lat'     => $lat,
                            'lng'     => $lng,
                        ];
                    }
                }
            }
        }

        return response()->json(['stations' => $stations]);
    }

    public function getGarbageIndex(Request $request)
    {
        $request->validate([
            'site_id' => 'required|string'
        ]);

        $response = Http::timeout(20)->get($this->usgsUrl, [
            'sites'       => $request->site_id,
            'parameterCd' => implode(',', $this->params),
            'format'      => 'json',
        ]);

        if (!$response->successful()) {
            return response()->json(['error' => 'Unable to fetch river data']);
        }

        $timeSeries = $response->json('value.timeSeries', []);
        $values = [];
        $stationName = null;

        foreach ($timeSeries as $series) {
            // Extract station name from the first series if not yet set
            if ($stationName === null && isset($series['sourceInfo']['siteName'])) {
                $stationName = $series['sourceInfo']['siteName'];
            }

            $code = $series['variable']['variableCode'][0]['value'] ?? null;
            $latest = collect($series['values'][0]['value'] ?? [])
                ->last()['value'] ?? null;

            $values[$code] = is_numeric($latest) ? (float)$latest : null;
        }

        $garbageIndex = round(
            ($this->normalize($values['00060'] ?? null, 50000) * 0.5) +
                ($this->normalize($values['00076'] ?? null, 300) * 0.3) +
                ($this->normalize($values['00065'] ?? null, 30) * 0.15) +
                ($this->normalize($values['00045'] ?? null, 5) * 0.05),
            2
        );

        return response()->json([
            'site_id' => $request->site_id,
            'station_name' => $stationName,
            'inputs' => [
                'discharge' => $values['00060'] ?? null,
                'turbidity' => $values['00076'] ?? null,
                'gage'      => $values['00065'] ?? null,
                'rain'      => $values['00045'] ?? null,
            ],
            'garbage_index' => $garbageIndex,
            'garbage_level' => $this->garbageLevel($garbageIndex),
        ]);
    }
}
