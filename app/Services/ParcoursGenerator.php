<?php

namespace App\Services;

use App\Models\Location;
use InvalidArgumentException;

class ParcoursGenerator
{
    /**
     * Generate a list of steps for a new game session.
     *
     * @param  int  $timeInMinutes
     * @param  string  $locomotion
     * @param  string  $difficulty
     * @param  int  $environmentId
     * @return array<int, array<string, mixed>>
     */
    public function generate(int $timeInMinutes, string $locomotion, string $difficulty, int $environmentId): array
    {
        $speeds = [
            'pieds' => 4,
            'velo' => 15,
            'voiture' => 30,
        ];

        if (! isset($speeds[$locomotion])) {
            throw new InvalidArgumentException("Locomotion inconnue : {$locomotion}");
        }

        $speedKmPerHour = $speeds[$locomotion];
        $maxDistanceKm = $speedKmPerHour * ($timeInMinutes / 60);

        $locations = Location::with(['enigmas' => function ($query) use ($difficulty) {
            $query->where('difficulty', $difficulty);
        }])
            ->where('environment_id', $environmentId)
            ->orderBy('order')
            ->get();

        return $locations->filter(function (Location $location) {
            return $location->enigmas->isNotEmpty();
        })->map(function (Location $location) use ($difficulty) {
            return [
                'location_id' => $location->id,
                'location_name' => $location->name,
                'order' => $location->order,
                'description' => $location->description,
                'coordinates' => $location->coordinates,
                'difficulty' => $difficulty,
                'enigma' => $location->enigmas->first(),
            ];
        })->values()->all();
    }
}
