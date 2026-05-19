<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ParcoursGenerator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EnvironmentController extends Controller
{
    public function index(): JsonResponse
    {
        $environments = DB::table('environments')
            ->select('id', 'name')
            ->get()
            ->map(function ($env) {
                // Obtenir le premier lieu de la ville pour définir le centre
                $firstLoc = DB::table('locations')
                    ->where('environment_id', $env->id)
                    ->orderBy('order')
                    ->selectRaw("ST_AsText(location) as location_wkt")
                    ->first();

                $centerCoords = null;
                if ($firstLoc && str_starts_with($firstLoc->location_wkt, 'POINT(')) {
                    $point = trim(substr($firstLoc->location_wkt, 6), ')');
                    $parts = explode(' ', $point);
                    if (count($parts) === 2) {
                        $centerCoords = [
                            'longitude' => (float)$parts[0],
                            'latitude' => (float)$parts[1],
                        ];
                    }
                }
                $env->center_coords = $centerCoords;
                return $env;
            });

        return response()->json([
            'success' => true,
            'environments' => $environments,
        ]);
    }

    public function initializeGame(Request $request, ParcoursGenerator $generator): JsonResponse
    {
        $validated = $request->validate([
            'mode' => ['required', 'string', 'in:solo,equipe,challenge'],
            'time_in_minutes' => ['required', 'integer', 'min:1'],
            'locomotion' => ['required', 'string', 'in:pieds,velo,voiture'],
            'difficulty' => ['required', 'string', 'in:enfant,1,2,3'],
            'environment_id' => ['required', 'integer', 'exists:environments,id'],
        ]);

        $steps = $generator->generate(
            $validated['time_in_minutes'],
            $validated['locomotion'],
            $validated['difficulty'],
            $validated['environment_id']
        );

        if (empty($steps)) {
            return response()->json([
                'success' => false,
                'message' => 'Aucun parcours disponible pour cette configuration.',
            ], 422);
        }

        $firstStep = $steps[0];
        $enigma = $firstStep['enigma'];

        $sessionId = DB::table('game_sessions')->insertGetId([
            'user_id' => $request->user()->id,
            'environment_id' => $validated['environment_id'],
            'mode' => $validated['mode'],
            'locomotion' => $validated['locomotion'],
            'difficulty' => $validated['difficulty'],
            'time_remaining' => $validated['time_in_minutes'] * 60,
            'status' => 'en_cours',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'session_id' => $sessionId,
            'first_enigma' => [
                'text' => $enigma['question_text'] ?? $enigma->question_text,
                'image' => $enigma['question_image'] ?? $enigma->question_image,
            ],
            'first_location' => [
                'id' => $firstStep['location_id'],
                'name' => $firstStep['location_name'],
                'description' => $firstStep['description'],
            ],
        ]);
    }
}
