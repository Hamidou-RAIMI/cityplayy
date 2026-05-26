<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EndGameController extends Controller
{
    public function missedSummary(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'location_ids' => ['required', 'array'],
            'location_ids.*' => ['required', 'integer', 'exists:locations,id'],
        ]);

        $latitude = $validated['latitude'];
        $longitude = $validated['longitude'];

        $locations = Location::with('enigmas')
            ->select([
                'locations.*',
                DB::raw("ST_Distance_Sphere(location, ST_GeomFromText(CONCAT('POINT(', ?, ' ', ?, ')'), 4326)) as distance"),
            ])
            ->whereIn('id', $validated['location_ids'])
            ->orderBy('distance')
            ->setBindings([$longitude, $latitude])
            ->get();

        return response()->json([
            'success' => true,
            'missed_locations' => $locations->map(function (Location $location) {
                return [
                    'id' => $location->id,
                    'name' => $location->name,
                    'description' => $location->description,
                    'distance_meters' => (float) $location->distance,
                    'photos' => $location->photos ?? [],
                    'enigmas' => $location->enigmas->map(fn($enigma) => [
                        'id' => $enigma->id,
                        'difficulty' => $enigma->difficulty,
                        'question_text' => $enigma->question_text,
                        'question_image' => $enigma->question_image,
                    ]),
                ];
            }),
        ]);
    }
}
