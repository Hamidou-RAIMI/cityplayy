<?php

namespace App\Http\Controllers;

use App\Models\Environment;
use App\Models\Location;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LocationController extends Controller
{
    public function store(Request $request, Environment $environment): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'order' => ['required', 'integer'],
            'description' => ['required', 'string', 'max:500'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $environment->locations()->create([
            'name' => $validated['name'],
            'order' => $validated['order'],
            'description' => $validated['description'],
            'coordinates' => DB::raw("ST_GeomFromText('POINT({$validated['longitude']} {$validated['latitude']})')"),
        ]);

        return redirect()
            ->route('environments.locations.index', $environment)
            ->with('success', 'Lieu créé avec succès.');
    }

    public function validatePosition(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'location_id' => ['required', 'integer', 'exists:locations,id'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $location = Location::with('enigmas')->findOrFail($validated['location_id']);

        $distance = DB::table('locations')
            ->where('id', $location->id)
            ->selectRaw(
                "ST_Distance_Sphere(coordinates, ST_GeomFromText(CONCAT('POINT(', ?, ' ', ?, ')'))) as distance",
                [$validated['longitude'], $validated['latitude']]
            )
            ->value('distance');

        if ($distance !== null && $distance <= 10) {
            return response()->json([
                'success' => true,
                'description' => $location->description,
                'photos' => $location->photos ?? [],
                'distance' => $distance,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Position trop éloignée du lieu attendu.',
            'options' => ['demander_indice', 'voir_solution', 'sauter'],
            'distance' => $distance,
        ], 422);
    }
}
