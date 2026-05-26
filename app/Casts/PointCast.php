<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Query\Expression;
use Illuminate\Support\Facades\DB;

class PointCast implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes)
    {
        if (is_array($value) && isset($value['latitude'], $value['longitude'])) {
            return $value;
        }

        if (is_string($value) && str_starts_with($value, 'POINT(')) {
            $point = trim(substr($value, 6), ')');
            [$longitude, $latitude] = explode(' ', $point);

            return [
                'latitude' => (float) $latitude,
                'longitude' => (float) $longitude,
            ];
        }

        return [
            'latitude' => null,
            'longitude' => null,
        ];
    }

    public function set($model, string $key, $value, array $attributes)
    {
        if (is_array($value) && isset($value['latitude'], $value['longitude'])) {
            return DB::raw("ST_GeomFromText('POINT({$value['longitude']} {$value['latitude']})', 4326)");
        }

        return $value;
    }
}
