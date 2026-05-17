<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class GameController extends Controller
{
    public function verifyLocation(Request $request)
    {
        // 1. Validation des données GPS reçues du smartphone
        $validated = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $userLat = $validated['latitude'];
        $userLng = $validated['longitude'];

        // 2. Récupération de la session de jeu et de l'énigme active (Exemple fictif)
        // Dans ton vrai projet, tu récupéreras l'ID de l'énigme active depuis la session ou Auth::user()
        $enigmaId = 1; 

        // 3. Requête MySQL Spatial avec ST_Distance_Sphere
        $enigma = DB::table('enigmas')
            ->select('id', 'title', 'location')
            ->selectRaw(
                'ST_Distance_Sphere(location, POINT(?, ?)) AS distance_in_meters', 
                [$userLng, $userLat]
            )
            ->where('id', $enigmaId)
            ->first();

        if (!$enigma) {
            return back()->withErrors(['message' => 'Énigme introuvable.']);
        }

        $distance = $enigma->distance_in_meters;

        // 4. Le verdict de l'Anti-Cheat (Limite stricte de 10 mètres)
        if ($distance <= 10) {
            // TODO: Logique de succès (ex: passer à l'étape suivante en DB, incrémenter le score)
            return to_route('player.game')->with('success', 'Félicitations ! Vous avez trouvé le lieu.');
        }

        // 5. Échec : Le joueur est trop loin
        $distanceArrondie = round($distance);
        return back()->withErrors([
            'message' => "Anti-Cheat : Vous êtes trop loin du lieu historique (Distance estimée : {$distanceArrondie} mètres). Rapprochez-vous !"
        ]);
    }




    public function checkPosition(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'session_id' => ['required', 'integer', 'exists:game_sessions,id'],
            'enigma_id' => ['required', 'integer', 'exists:enigmas,id'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $user = $request->user();

        $session = DB::table('game_sessions')->where('id', $validated['session_id'])->first();
        if (! $session) {
            return response()->json(['success' => false, 'message' => 'Session introuvable.'], 404);
        }

        $enigma = DB::table('enigmas')
            ->where('id', $validated['enigma_id'])
            ->first();

        if (! $enigma) {
            return response()->json(['success' => false, 'message' => 'Énigme introuvable.'], 404);
        }

        $location = DB::table('locations')
            ->where('id', $enigma->location_id)
            ->first();

        if (! $location) {
            return response()->json(['success' => false, 'message' => 'Lieu introuvable.'], 404);
        }

        $distance = DB::table('locations')
            ->where('id', $location->id)
            ->selectRaw(
                "ST_Distance_Sphere(coordinates, ST_GeomFromText(CONCAT('POINT(', ?, ' ', ?, ')'))) as distance",
                [$validated['longitude'], $validated['latitude']]
            )
            ->value('distance');

        if ($distance === null || $distance > 10) {
            return response()->json([
                'success' => false,
                'message' => 'Vous êtes trop loin du lieu attendu.',
                'distance_meters' => $distance,
                'options' => ['demander_indice', 'voir_solution', 'sauter'],
            ], 422);
        }

        $pointsAwarded = 0;

        if ($session->mode === 'equipe') {
            $teamId = DB::table('team_user')
                ->where('user_id', $user->id)
                ->value('team_id');

            if ($teamId) {
                $memberIds = DB::table('team_user')
                    ->where('team_id', $teamId)
                    ->pluck('user_id')
                    ->toArray();

                $pointsAwarded = 100;

                if (Schema::hasTable('enigma_user')) {
                    foreach ($memberIds as $memberId) {
                        DB::table('enigma_user')->updateOrInsert(
                            [
                                'user_id' => $memberId,
                                'enigma_id' => $enigma->id,
                                'session_id' => $session->id,
                            ],
                            [
                                'solved_at' => now(),
                                'points' => $pointsAwarded,
                                'updated_at' => now(),
                            ]
                        );
                    }
                }
            }
        }

        if ($session->mode === 'challenge') {
            $solverCount = Schema::hasTable('enigma_user')
                ? DB::table('enigma_user')
                    ->where('enigma_id', $enigma->id)
                    ->where('session_id', $session->id)
                    ->count()
                : 0;

            $pointsAwarded = $solverCount === 0 ? 100 : ($solverCount === 1 ? 50 : 0);

            if (Schema::hasTable('enigma_user') && $pointsAwarded > 0) {
                DB::table('enigma_user')->insert([
                    'user_id' => $user->id,
                    'enigma_id' => $enigma->id,
                    'session_id' => $session->id,
                    'points' => $pointsAwarded,
                    'solved_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        DB::table('game_sessions')
            ->where('id', $session->id)
            ->update(['updated_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => 'Étape validée.',
            'points_awarded' => $pointsAwarded,
            'location' => [
                'name' => $location->name,
                'description' => Str::limit($location->description, 500),
                'photos' => $location->photos ?? [],
            ],
        ]);
    }

    public function handleFailureOption(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'enigma_id' => ['required', 'integer', 'exists:enigmas,id'],
            'option' => ['required', 'string', 'in:demander_indice,voir_solution,sauter'],
        ]);

        $enigma = DB::table('enigmas')->where('id', $validated['enigma_id'])->first();

        if (! $enigma) {
            return response()->json(['success' => false, 'message' => 'Énigme introuvable.'], 404);
        }

        return match ($validated['option']) {
            'demander_indice' => response()->json([
                'success' => true,
                'message' => 'Indice demandé.',
                'hint' => $enigma->hint_text,
            ]),
            'voir_solution' => response()->json([
                'success' => true,
                'message' => 'Solution fournie.',
                'solution' => $enigma->solution_text ?? 'Solution indisponible.',
            ]),
            'sauter' => response()->json([
                'success' => true,
                'message' => 'Énigme sautée. Passez à la suivante.',
            ]),
        };
    }

    public function pauseOrTerminate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'session_id' => ['required', 'integer', 'exists:game_sessions,id'],
            'action' => ['required', 'string', 'in:pause,terminate'],
            'time_remaining' => ['nullable', 'integer', 'min:0'],
            'current_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'current_longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'solved_count' => ['nullable', 'integer', 'min:0'],
            'total_steps' => ['nullable', 'integer', 'min:0'],
            'missed_location_ids' => ['nullable', 'array'],
            'missed_location_ids.*' => ['integer', 'exists:locations,id'],
        ]);

        $session = DB::table('game_sessions')->where('id', $validated['session_id'])->first();
        if (! $session) {
            return response()->json(['success' => false, 'message' => 'Session introuvable.'], 404);
        }

        if ($validated['action'] === 'pause') {
            DB::table('game_sessions')
                ->where('id', $session->id)
                ->update([
                    'status' => 'pause',
                    'time_remaining' => $validated['time_remaining'] ?? $session->time_remaining,
                    'updated_at' => now(),
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Partie mise en pause.',
                'time_remaining' => $validated['time_remaining'] ?? $session->time_remaining,
            ]);
        }

        $missedLocations = [];
        if (! empty($validated['missed_location_ids']) && isset($validated['current_latitude'], $validated['current_longitude'])) {
            $missedLocations = DB::table('locations')
                ->whereIn('id', $validated['missed_location_ids'])
                ->select('id', 'name', 'description', DB::raw(
                    "ST_Distance_Sphere(coordinates, ST_GeomFromText(CONCAT('POINT(', ?, ' ', ?, ')'))) as distance",
                    [$validated['current_longitude'], $validated['current_latitude']]
                ))
                ->orderBy('distance')
                ->get()
                ->map(function ($location) {
                    return [
                        'id' => $location->id,
                        'name' => $location->name,
                        'description' => Str::limit($location->description, 500),
                        'distance_meters' => (float) $location->distance,
                    ];
                });
        }

        DB::table('game_sessions')
            ->where('id', $session->id)
            ->update(['status' => 'termine', 'updated_at' => now()]);

        $solvedCount = $validated['solved_count'] ?? 0;
        $totalSteps = $validated['total_steps'] ?? max(1, $solvedCount + count($missedLocations));
        $successRatio = round(($solvedCount / $totalSteps) * 100, 2);

        return response()->json([
            'success' => true,
            'message' => 'Partie terminée.',
            'summary' => [
                'solved_count' => $solvedCount,
                'total_steps' => $totalSteps,
                'success_ratio' => $successRatio,
                'missed_locations' => $missedLocations,
            ],
        ]);
    }
}
