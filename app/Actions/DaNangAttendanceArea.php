<?php

namespace App\Actions;

class DaNangAttendanceArea
{
    public static function contains(float $latitude, float $longitude): bool
    {
        // Code 48 from ThangLeQuoc/vietnamese-provinces-database, licensed in resources/da-nang.LICENSE.
        static $boundary;
        if ($boundary === null) {
            $boundary = json_decode(file_get_contents(resource_path('da-nang.geojson')), true, 512, JSON_THROW_ON_ERROR)['features'][0];
        }
        [$west, $south, $east, $north] = $boundary['bbox'];
        if ($longitude < $west || $longitude > $east || $latitude < $south || $latitude > $north) {
            return false;
        }

        foreach ($boundary['geometry']['coordinates'] as $polygon) {
            if (!self::insideRing($longitude, $latitude, $polygon[0])) {
                continue;
            }
            foreach (array_slice($polygon, 1) as $hole) {
                if (self::insideRing($longitude, $latitude, $hole)) {
                    continue 2;
                }
            }
            return true;
        }

        return false;
    }

    private static function insideRing(float $x, float $y, array $ring): bool
    {
        $inside = false;
        for ($i = 0, $j = count($ring) - 1; $i < count($ring); $j = $i++) {
            [$xi, $yi] = $ring[$i];
            [$xj, $yj] = $ring[$j];
            if (($yi > $y) !== ($yj > $y) && $x < $xi + ($xj - $xi) * ($y - $yi) / ($yj - $yi)) {
                $inside = !$inside;
            }
        }

        return $inside;
    }
}
