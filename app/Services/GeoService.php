<?php

namespace App\Services;

use App\Models\Zone;
use App\Models\Office;

class GeoService
{
    public function findOfficeByCoordinates(float $lat, float $lng): ?Office
    {
        $zone = Zone::pointInPolygon($lat, $lng);

        return $zone ? $zone->office : null;
    }

    public function validateGeoJson(array $geojson): bool
    {
        if (!isset($geojson['type']) || $geojson['type'] !== 'Polygon') {
            return false;
        }

        if (!isset($geojson['coordinates']) || !is_array($geojson['coordinates'])) {
            return false;
        }

        if (empty($geojson['coordinates']) || empty($geojson['coordinates'][0])) {
            return false;
        }

        $ring = $geojson['coordinates'][0];
        if (count($ring) < 4) {
            return false;
        }

        $firstPoint = $ring[0];
        $lastPoint = $ring[count($ring) - 1];

        if ($firstPoint[0] !== $lastPoint[0] || $firstPoint[1] !== $lastPoint[1]) {
            return false;
        }

        return true;
    }
}

