<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

use App\Services\TrophyService;

class GameController extends Controller
{

public function joinGame($token)
{
    // On vérifie en base de données si le token de l'invitation existe
    $invitation = DB::table('invitations')->where('token', $token)->first();

    if (!$invitation) {
        return redirect()->route('player.home')->with('error', 'Lien d\'invitation invalide.');
    }

    $environment = DB::table('environments')->where('id', $invitation->environment_id)->first();

    // Obtenir le centre ou premier lieu de la ville pour la géolocalisation
    $firstLocation = DB::table('locations')
        ->where('environment_id', $invitation->environment_id)
        ->orderBy('order')
        ->first();

    $centerCoords = null;
    if ($firstLocation) {
        $locWithCoords = DB::table('locations')
            ->where('id', $firstLocation->id)
            ->selectRaw("ST_AsText(location) as location_wkt")
            ->first();

        if ($locWithCoords && str_starts_with($locWithCoords->location_wkt, 'POINT(')) {
            $point = trim(substr($locWithCoords->location_wkt, 6), ')');
            $parts = explode(' ', $point);
            if (count($parts) === 2) {
                $centerCoords = [
                    'longitude' => (float)$parts[0],
                    'latitude' => (float)$parts[1],
                ];
            }
        }
    }

    // On affiche l'interface du jeu et on passe le token au composant Vue
    return \Inertia\Inertia::render('Player/ActiveGame', [
        'token' => $token,
        'environment' => $environment,
        'centerCoords' => $centerCoords,
    ]);
}
    /**
     *  récupère la sesssion de jeu du joueur à partir du lien d'invitation.
     * Appelé en arrière-plan (Axios) dès que le jjoueur ouvre la page du jeu.
     */

    public function startGame(Request $request, \App\Services\ParcoursGenerator $generator): JsonResponse
    {
        $user = $request->user();

        // 1. Si on ne transmet pas de paramètres de configuration de nouvelle session (pas de difficulty),
        // on vérifie s'il existe une session active pour ce joueur (avec ou sans jeton)
        if (!$request->has('difficulty')) {
            $validated = $request->validate([
                'token' => ['nullable', 'string', 'exists:invitations,token'],
                'challenge_token' => ['nullable', 'string', 'exists:game_sessions,invite_token'],
            ]);

            $environmentId = null;
            if (!empty($validated['token'])) {
                $invitation = DB::table('invitations')->where('token', $validated['token'])->first();
                if ($invitation) {
                    $environmentId = $invitation->environment_id;
                }
            }

            // Si un token de challenge est fourni, on tente de rejoindre cette session de challenge
            if (!empty($validated['challenge_token'])) {
                $challengeSession = DB::table('game_sessions')
                    ->where('invite_token', $validated['challenge_token'])
                    ->whereIn('status', ['en_cours', 'pause'])
                    ->first();
                if ($challengeSession) {
                    DB::table('users')->where('id', $user->id)->update(['active_challenge_session_id' => $challengeSession->id]);
                    $existingSession = $challengeSession;
                }
            }

            // Si l'utilisateur fait partie d'une équipe, on vérifie si le créateur a déjà lancé la partie
            $teamId = DB::table('team_user')->where('user_id', $user->id)->value('team_id');
            if ($teamId) {
                $teamCreatorId = DB::table('teams')->where('id', $teamId)->value('creator_id');
                if ($user->id !== $teamCreatorId) {
                    $creatorSessionQuery = DB::table('game_sessions')
                        ->where('user_id', $teamCreatorId)
                        ->whereIn('status', ['en_cours', 'pause']);

                    if ($environmentId) {
                        $creatorSessionQuery->where('environment_id', $environmentId);
                    }

                    $creatorSession = $creatorSessionQuery->first();

                    if ($creatorSession) {
                        // On vérifie si ce membre a déjà sa session répliquée
                        $existingSession = DB::table('game_sessions')
                            ->where('user_id', $user->id)
                            ->where('environment_id', $creatorSession->environment_id)
                            ->whereIn('status', ['en_cours', 'pause'])
                            ->first();

                        if (!$existingSession) {
                            // On réplique la session du créateur de l'équipe pour ce membre
                            $newSessionId = DB::table('game_sessions')->insertGetId([
                                'user_id' => $user->id,
                                'environment_id' => $creatorSession->environment_id,
                                'mode' => 'equipe',
                                'locomotion' => $creatorSession->locomotion,
                                'difficulty' => $creatorSession->difficulty,
                                'time_remaining' => $creatorSession->time_remaining,
                                'status' => 'en_cours',
                                'total_steps' => $creatorSession->total_steps ?? 0,
                                'solved_count' => $creatorSession->solved_count ?? 0,
                                'abandoned_count' => $creatorSession->abandoned_count ?? 0,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                            $existingSession = DB::table('game_sessions')->where('id', $newSessionId)->first();
                        }
                    }
                }
            }

            // Si l'utilisateur est lié à une session de challenge active
            if (!isset($existingSession) && $user->active_challenge_session_id) {
                $challengeSession = DB::table('game_sessions')
                    ->where('id', $user->active_challenge_session_id)
                    ->whereIn('status', ['en_cours', 'pause'])
                    ->first();
                if ($challengeSession) {
                    $existingSession = $challengeSession;
                } else {
                    DB::table('users')->where('id', $user->id)->update(['active_challenge_session_id' => null]);
                }
            }

            if (!isset($existingSession)) {
                $existingSessionQuery = DB::table('game_sessions')
                    ->where('user_id', $user->id)
                    ->whereIn('status', ['en_cours', 'pause']);

                if ($environmentId) {
                    $existingSessionQuery->where('environment_id', $environmentId);
                }

                $existingSession = $existingSessionQuery->first();
            }

            if ($existingSession) {
                // Calcul du temps restant réel pour une session en cours
                $actualTimeRemaining = $existingSession->time_remaining;
                if ($existingSession->status === 'en_cours') {
                    $elapsed = \Carbon\Carbon::parse($existingSession->updated_at)->diffInSeconds(now());
                    $actualTimeRemaining = max(0, $actualTimeRemaining - $elapsed);
                }

                // Régénérer le parcours dynamiquement avec les paramètres de la session existante
                $steps = $generator->generate(
                    max(5, (int)($actualTimeRemaining / 60)),
                    $existingSession->locomotion,
                    $existingSession->difficulty,
                    $existingSession->environment_id
                );

                if (empty($steps)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Aucun parcours disponible pour cette configuration de session existante.',
                    ], 422);
                }

                // Déterminer quelles énigmes ont déjà été résolues
                $solvedEnigmaIds = DB::table('enigma_user')
                    ->where('session_id', $existingSession->id)
                    ->where('user_id', $user->id)
                    ->whereNotNull('solved_at')
                    ->pluck('enigma_id')
                    ->toArray();

                $currentStepIndex = 0;
                foreach ($steps as $index => $step) {
                    if (!in_array($step['enigma']->id, $solvedEnigmaIds)) {
                        $currentStepIndex = $index;
                        break;
                    }
                }

                $isCompleted = count($steps) > 0 && count($solvedEnigmaIds) === count($steps);

                // Obtenir le premier lieu de la ville pour la géolocalisation
                $firstLocation = DB::table('locations')
                    ->where('environment_id', $existingSession->environment_id)
                    ->orderBy('order')
                    ->first();

                $centerCoords = null;
                if ($firstLocation) {
                    $locWithCoords = DB::table('locations')
                        ->where('id', $firstLocation->id)
                        ->selectRaw("ST_AsText(location) as location_wkt")
                        ->first();

                    if ($locWithCoords && str_starts_with($locWithCoords->location_wkt, 'POINT(')) {
                        $point = trim(substr($locWithCoords->location_wkt, 6), ')');
                        $parts = explode(' ', $point);
                        if (count($parts) === 2) {
                            $centerCoords = [
                                'longitude' => (float)$parts[0],
                                'latitude' => (float)$parts[1],
                            ];
                        }
                    }
                }

                $myScore = DB::table('enigma_user')
                    ->where('session_id', $existingSession->id)
                    ->where('user_id', $user->id)
                    ->sum('points');

                return response()->json([
                    'success' => true,
                    'has_active_session' => true,
                    'is_completed' => $isCompleted,
                    'session_id' => $existingSession->id,
                    'environment_id' => $existingSession->environment_id,
                    'center_coords' => $centerCoords,
                    'mode' => $existingSession->mode,
                    'locomotion' => $existingSession->locomotion,
                    'difficulty' => $existingSession->difficulty,
                    'time_remaining' => $actualTimeRemaining,
                    'steps' => $steps,
                    'current_step_index' => $currentStepIndex,
                    'solved_steps' => $solvedEnigmaIds,
                    'invite_token' => $existingSession->invite_token,
                    'session_score' => (int)$myScore,
                ]);
            }

            // Pas de session active en cours
            return response()->json([
                'success' => false,
                'has_active_session' => false,
                'message' => 'Aucune session active. Veuillez configurer et démarrer la partie.',
            ]);
        }

        // 2. Sinon, c'est une demande de création de nouvelle session !
        $validated = $request->validate([
            'token' => ['nullable', 'string', 'exists:invitations,token'],
            'city_id' => ['nullable', 'integer', 'exists:environments,id'],
            'mode' => ['required', 'string', 'in:solo,equipe,challenge'],
            'difficulty' => ['required', 'string', 'in:enfant,1,2,3'],
            'locomotion' => ['required', 'string', 'in:pieds,velo,voiture'],
            'time_in_minutes' => ['required', 'integer', 'min:1'],
        ]);

        if (empty($validated['token']) && empty($validated['city_id'])) {
            return response()->json([
                'success' => false,
                'message' => 'Veuillez fournir un jeton d\'invitation ou sélectionner une ville.',
            ], 422);
        }

        $environmentId = null;
        if (!empty($validated['token'])) {
            $invitation = DB::table('invitations')->where('token', $validated['token'])->first();
            $environmentId = $invitation->environment_id;
        } else {
            $environmentId = $validated['city_id'];
        }

        // Si l'utilisateur fait partie d'une équipe et qu'il n'est pas le créateur, on s'assure qu'il n'essaie pas de créer manuellement
        $teamId = DB::table('team_user')->where('user_id', $user->id)->value('team_id');
        if ($teamId) {
            $teamCreatorId = DB::table('teams')->where('id', $teamId)->value('creator_id');
            if ($user->id !== $teamCreatorId) {
                return response()->json([
                    'success' => false,
                    'message' => "Seul le créateur de l'équipe peut configurer et lancer la partie. Veuillez patienter.",
                ], 403);
            }
        }

        // Générer le parcours via le service
        $steps = $generator->generate(
            $validated['time_in_minutes'],
            $validated['locomotion'],
            $validated['difficulty'],
            $environmentId
        );

        if (empty($steps)) {
            return response()->json([
                'success' => false,
                'message' => 'Aucun parcours disponible pour cette configuration.',
            ], 422);
        }

        // Si une énigme de départ spécifique a été demandée, on réorganise le parcours pour qu'elle soit en premier
        if ($request->has('start_enigma_id')) {
            $startEnigmaId = (int)$request->input('start_enigma_id');
            $foundIndex = null;
            foreach ($steps as $idx => $step) {
                if (isset($step['enigma']) && $step['enigma']->id === $startEnigmaId) {
                    $foundIndex = $idx;
                    break;
                }
            }
            if ($foundIndex !== null) {
                $targetStep = $steps[$foundIndex];
                unset($steps[$foundIndex]);
                array_unshift($steps, $targetStep);
                $steps = array_values($steps);
            }
        }

        // Terminer les anciennes sessions actives de l'utilisateur pour éviter les conflits
        DB::table('game_sessions')
            ->where('user_id', $user->id)
            ->whereIn('status', ['en_cours', 'pause'])
            ->update(['status' => 'termine', 'updated_at' => now()]);

        $inviteToken = ($validated['mode'] === 'challenge') ? 'CH-' . strtoupper(Str::random(8)) : null;

        $sessionId = DB::table('game_sessions')->insertGetId([
            'user_id' => $user->id,
            'environment_id' => $environmentId,
            'mode' => $validated['mode'],
            'locomotion' => $validated['locomotion'],
            'difficulty' => $validated['difficulty'],
            'time_remaining' => $validated['time_in_minutes'] * 60,
            'status' => 'en_cours',
            'invite_token' => $inviteToken,
            'total_steps' => count($steps),
            'solved_count' => 0,
            'abandoned_count' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($validated['mode'] === 'challenge') {
            DB::table('users')->where('id', $user->id)->update(['active_challenge_session_id' => $sessionId]);
        }

        if (!empty($validated['token'])) {
            // Mettre à jour le compteur d'utilisations du lien de la mairie
            DB::table('invitations')
                ->where('token', $validated['token'])
                ->increment('uses_count');
        }

        return response()->json([
            'success' => true,
            'has_active_session' => true,
            'session_id' => $sessionId,
            'mode' => $validated['mode'],
            'locomotion' => $validated['locomotion'],
            'difficulty' => $validated['difficulty'],
            'time_remaining' => $validated['time_in_minutes'] * 60,
            'invite_token' => $inviteToken,
            'steps' => $steps,
            'current_step_index' => 0,
            'solved_steps' => [],
            'message' => 'Nouvelle partie démarrée avec succès !',
        ]);
    }

    /**
     * Vérification de la position GPS en temps réel (Anti-Cheat ST_Distance_Sphere)
     */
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

        $enigma = DB::table('enigmas')->where('id', $validated['enigma_id'])->first();
        if (! $enigma) {
            return response()->json(['success' => false, 'message' => 'Énigme introuvable.'], 404);
        }

        $location = DB::table('locations')->where('id', $enigma->location_id)->first();
        if (! $location) {
            return response()->json(['success' => false, 'message' => 'Lieu introuvable.'], 404);
        }

        $distance = DB::table('locations')
            ->where('id', $location->id)
            ->selectRaw(
                "ST_Distance_Sphere(location, ST_GeomFromText(CONCAT('POINT(', ?, ' ', ?, ')'),4326)) as distance",
                [$validated['longitude'], $validated['latitude']]
            )
            ->value('distance');

        if ($distance === null || $distance > 1000) {
            return response()->json([
                'success' => false,
                'message' => 'Vous êtes trop loin du lieu attendu.',
                'distance_meters' => $distance,
                'options' => ['demander_indice', 'voir_solution', 'sauter'],
            ], 422);
        }

        $pointsAwarded = 0;

        if ($session->mode === 'solo' || ($session->mode !== 'equipe' && $session->mode !== 'challenge')) {
            $pointsAwarded = 100;
            if (Schema::hasTable('enigma_user')) {
                $existing = DB::table('enigma_user')
                    ->where('user_id', $user->id)
                    ->where('enigma_id', $enigma->id)
                    ->where('session_id', $session->id)
                    ->first();
                $penalty = $existing ? $existing->points : 0;

                DB::table('enigma_user')->updateOrInsert(
                    ['user_id' => $user->id, 'enigma_id' => $enigma->id, 'session_id' => $session->id],
                    ['solved_at' => now(), 'is_new' => false, 'points' => $pointsAwarded + $penalty, 'updated_at' => now()]
                );
            }
        }

        if ($session->mode === 'equipe') {
            $teamId = DB::table('team_user')->where('user_id', $user->id)->value('team_id');

            if ($teamId) {
                $memberIds = DB::table('team_user')->where('team_id', $teamId)->pluck('user_id')->toArray();
                $pointsAwarded = 100;

                if (Schema::hasTable('enigma_user')) {
                    foreach ($memberIds as $memberId) {
                        $existing = DB::table('enigma_user')
                            ->where('user_id', $memberId)
                            ->where('enigma_id', $enigma->id)
                            ->where('session_id', $session->id)
                            ->first();
                        $penalty = $existing ? $existing->points : 0;

                        DB::table('enigma_user')->updateOrInsert(
                            ['user_id' => $memberId, 'enigma_id' => $enigma->id, 'session_id' => $session->id],
                            ['solved_at' => now(), 'is_new' => false, 'points' => $pointsAwarded + $penalty, 'updated_at' => now()]
                        );
                    }
                }
            }
        }

        if ($session->mode === 'challenge') {
            $solverCount = Schema::hasTable('enigma_user')
                ? DB::table('enigma_user')->where('enigma_id', $enigma->id)->where('session_id', $session->id)->whereNotNull('solved_at')->count()
                : 0;

            $pointsAwarded = $solverCount === 0 ? 100 : ($solverCount === 1 ? 50 : 0);

            if (Schema::hasTable('enigma_user') && $pointsAwarded > 0) {
                $existing = DB::table('enigma_user')
                    ->where('user_id', $user->id)
                    ->where('enigma_id', $enigma->id)
                    ->where('session_id', $session->id)
                    ->first();

                if ($existing) {
                    DB::table('enigma_user')
                        ->where('id', $existing->id)
                        ->update([
                            'solved_at' => now(),
                            'is_new' => false,
                            'points' => $pointsAwarded + $existing->points,
                            'updated_at' => now(),
                        ]);
                } else {
                    DB::table('enigma_user')->insert([
                        'user_id' => $user->id,
                        'enigma_id' => $enigma->id,
                        'session_id' => $session->id,
                        'points' => $pointsAwarded,
                        'solved_at' => now(),
                        'is_new' => false,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        DB::table('game_sessions')->where('id', $session->id)->update([
            'solved_count' => DB::raw('solved_count + 1'),
            'updated_at' => now()
        ]);

        $myScore = 0;
        if (Schema::hasTable('enigma_user')) {
            $myScore = DB::table('enigma_user')
                ->where('session_id', $session->id)
                ->where('user_id', $user->id)
                ->sum('points');
        }

        // Vérification des trophées si on est en mode challenge
        $newTrophies = [];
        if ($session->mode === 'challenge') {
            // Récupérer la mairie associée à l'environnement de la session
            $environment = DB::table('environments')->where('id', $session->environment_id)->first();
            
            if ($environment && $environment->mairie_id) {
                $mairieChallengeScore = DB::table('enigma_user')
                    ->join('game_sessions', 'enigma_user.session_id', '=', 'game_sessions.id')
                    ->where('enigma_user.user_id', $user->id)
                    ->where('game_sessions.mode', 'challenge')
                    ->where('game_sessions.environment_id', $session->environment_id) // Points gagnés dans cette ville
                    ->sum('enigma_user.points');

                $trophyService = new TrophyService();
                $newTrophies = $trophyService->checkAndAwardTrophies($user, (int)$mairieChallengeScore, $environment->mairie_id);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Étape validée.',
            'points_awarded' => $pointsAwarded,
            'session_score' => (int)$myScore,
            'new_trophies' => $newTrophies,
            'location' => [
                'name' => $location->name,
                'description' => Str::limit($location->description, 500),
                'photos' => $location->photos ?? [],
            ],
        ]);
    }

    /**
     * Gestion des options d'échec (Indices, Solutions, Sauter l'étape)
     */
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

        $user = $request->user();
        
        $session = DB::table('game_sessions')
            ->where(function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('id', $user->active_challenge_session_id);
            })
            ->whereIn('status', ['en_cours', 'pause'])
            ->first();

        $pointsDeduction = 0;
        $isSkip = false;
        if ($validated['option'] === 'demander_indice') {
            $pointsDeduction = -10;
        } elseif ($validated['option'] === 'sauter') {
            $pointsDeduction = -20;
            $isSkip = true;
        }

        if ($session && $pointsDeduction !== 0) {
            $memberIds = [$user->id];
            if ($session->mode === 'equipe') {
                $teamId = $session->team_id ?? $user->team_id;
                if ($teamId) {
                    $memberIds = DB::table('team_user')
                        ->where('team_id', $teamId)
                        ->pluck('user_id')
                        ->toArray();
                    if (!in_array($user->id, $memberIds)) {
                        $memberIds[] = $user->id;
                    }
                }
            }

            foreach ($memberIds as $memberId) {
                $existing = DB::table('enigma_user')
                    ->where('user_id', $memberId)
                    ->where('enigma_id', $enigma->id)
                    ->where('session_id', $session->id)
                    ->first();

                $updateOrInsertData = [
                    'points' => $existing ? ($existing->points + $pointsDeduction) : $pointsDeduction,
                    'updated_at' => now(),
                ];
                if ($isSkip) {
                    $updateOrInsertData['abandoned_at'] = now();
                    $updateOrInsertData['is_new'] = false;
                }

                if ($existing) {
                    DB::table('enigma_user')
                        ->where('id', $existing->id)
                        ->update($updateOrInsertData);
                } else {
                    $insertData = array_merge([
                        'user_id' => $memberId,
                        'enigma_id' => $enigma->id,
                        'session_id' => $session->id,
                        'created_at' => now(),
                    ], $updateOrInsertData);
                    DB::table('enigma_user')->insert($insertData);
                }
            }

            if ($isSkip) {
                DB::table('game_sessions')->where('id', $session->id)->update([
                    'solved_count' => DB::raw('solved_count + 1'),
                    'abandoned_count' => DB::raw('abandoned_count + 1'),
                    'updated_at' => now()
                ]);
            }
        }

        $myScore = 0;
        if ($session) {
            $myScore = DB::table('enigma_user')
                ->where('session_id', $session->id)
                ->where('user_id', $user->id)
                ->sum('points');
        }

        return match ($validated['option']) {
            'demander_indice' => response()->json([
                'success' => true,
                'message' => 'Indice demandé.',
                'hint' => $enigma->hint_text,
                'session_score' => (int)$myScore,
            ]),
            'voir_solution' => response()->json([
                'success' => true,
                'message' => 'Solution fournie.',
                'solution' => $enigma->solution_text ?? 'Solution indisponible.',
                'session_score' => (int)$myScore,
            ]),
            'sauter' => response()->json([
                'success' => true,
                'message' => 'Énigme sautée. Passez à la suivante.',
                'session_score' => (int)$myScore,
            ]),
        };
    }

    /**
     * Pause ou arrêt complet de la session de jeu
     */
   public function pauseOrTerminate(Request $request): JsonResponse
{
    $validated = $request->validate([
        'session_id' => ['required', 'integer', 'exists:game_sessions,id'],
        'action' => ['required', 'string', 'in:pause,terminate'],
        'current_enigma_id' => ['nullable', 'integer', 'exists:enigmas,id'],
        'time_remaining' => ['nullable', 'integer', 'min:0'],
        'current_latitude' => ['nullable', 'numeric', 'between:-90,90'],
        'current_longitude' => ['nullable', 'numeric', 'between:-180,180'],
        'solved_count' => ['nullable', 'integer', 'min:0'],
        'total_steps' => ['nullable', 'integer', 'min:0'],
        'missed_location_ids' => ['nullable', 'array'],
        'missed_location_ids.*' => ['integer', 'exists:locations,id'],
    ]);

    $user = $request->user();

    $session = DB::table('game_sessions')
        ->where('id', $validated['session_id'])
        ->first();

    if (!$session) {
        return response()->json([
            'success' => false,
            'message' => 'Session introuvable.'
        ], 404);
    }

    // ----------- PAUSE -----------
    if ($validated['action'] === 'pause') {

        DB::table('game_sessions')
            ->where('id', $session->id)
            ->update([
                'status' => 'pause',
                'time_remaining' => $validated['time_remaining']
                    ?? $session->time_remaining,
                'updated_at' => now(),
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Partie mise en pause.',
            'time_remaining' => $validated['time_remaining']
                ?? $session->time_remaining,
        ]);
    }

    // ----------- TERMINER -----------
    
    // Si une énigme actuelle est fournie, la marquer comme abandonnée
    if (!empty($validated['current_enigma_id'])) {
        $existing = DB::table('enigma_user')
            ->where('user_id', $user->id)
            ->where('enigma_id', $validated['current_enigma_id'])
            ->where('session_id', $session->id)
            ->first();

        if ($existing) {
            // L'énigme a déjà un record, la marquer comme abandonnée si pas déjà résolue
            if (!$existing->solved_at) {
                DB::table('enigma_user')
                    ->where('id', $existing->id)
                    ->update([
                        'abandoned_at' => now(),
                        'is_new' => false,
                        'updated_at' => now(),
                    ]);
            }
        } else {
            // Créer un record pour marquer l'énigme comme abandonnée
            DB::table('enigma_user')->insert([
                'user_id' => $user->id,
                'enigma_id' => $validated['current_enigma_id'],
                'session_id' => $session->id,
                'points' => 0,
                'abandoned_at' => now(),
                'is_new' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    $missedLocations = [];

    if (
        !empty($validated['missed_location_ids']) &&
        isset(
            $validated['current_latitude'],
            $validated['current_longitude']
        )
    ) {

        $missedLocations = DB::table('locations')
            ->whereIn(
                'id',
                $validated['missed_location_ids']
            )
            ->select(
                'id',
                'name',
                'description'
            )
            ->selectRaw(
                "
                ST_Distance_Sphere(
                    location,
                    ST_GeomFromText(
                        CONCAT('POINT(', ?, ' ', ?, ')'),
                        4326
                    )
                ) as distance
                ",
                [
                    $validated['current_longitude'],
                    $validated['current_latitude']
                ]
            )
            ->orderBy('distance')
            ->get()
            ->map(function ($location) {

                return [
                    'id' => $location->id,
                    'name' => $location->name,
                    'description' => Str::limit(
                        $location->description,
                        500
                    ),
                    'distance_meters' => (float)$location->distance,
                ];

            });
    }

    $solvedCount =
        $validated['solved_count']
        ?? $session->solved_count
        ?? 0;

    $totalSteps =
        $validated['total_steps']
        ?? $session->total_steps
        ?? max(
            1,
            $solvedCount + count($missedLocations)
        );

    $abandonedCount = max(
        0,
        $totalSteps - $solvedCount
    );

    $updateData = [
        'status' => 'termine',
        'total_steps' => $totalSteps,
        'solved_count' => $solvedCount,
        'abandoned_count' => $abandonedCount,
        'updated_at' => now(),
    ];

    if ($session->mode === 'challenge') {
        $otherPlayer = DB::table('users')
            ->where(function($q) use ($session) {
                $q->where('active_challenge_session_id', $session->id)
                  ->orWhere('id', $session->user_id);
            })
            ->where('id', '!=', $user->id)
            ->first();

        if ($otherPlayer) {
            $updateData['winner_id'] = $otherPlayer->id;
        }
        $updateData['abandoned_by'] = $user->id;
    }

    DB::table('game_sessions')
        ->where('id', $session->id)
        ->update($updateData);

    DB::table('users')
        ->where('id', $user->id)
        ->update([
            'active_challenge_session_id' => null
        ]);

    $successRatio = round(
        ($solvedCount / max(1, $totalSteps)) * 100,
        2
    );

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

    public function getSessionStatus($id): JsonResponse
    {
        $session = DB::table('game_sessions')->where('id', $id)->first();
        if (!$session) {
            return response()->json(['success' => false, 'message' => 'Session introuvable.'], 404);
        }

        // Récupérer les participants
        $players = DB::table('users')
            ->where('active_challenge_session_id', $session->id)
            ->orWhere('id', $session->user_id)
            ->select('id', 'name')
            ->get()
            ->unique('id')
            ->values();

        // Récupérer les énigmes résolues et points
        $solvedData = DB::table('enigma_user')
            ->where('session_id', $session->id)
            ->get();

        // Formater les joueurs avec leurs scores
        $playerList = $players->map(function ($player) use ($solvedData) {
            $playerSolved = $solvedData->where('user_id', $player->id);
            $playerSolvedCount = $playerSolved->whereNotNull('solved_at')->count();
            $playerSolvedIds = $playerSolved->whereNotNull('solved_at')->pluck('enigma_id')->toArray();
            return [
                'id' => $player->id,
                'name' => $player->name,
                'total_points' => (int)$playerSolved->sum('points'),
                'solved_count' => $playerSolvedCount,
                'solved_enigma_ids' => $playerSolvedIds,
            ];
        });

        // Calcul du temps restant réel
        $actualTimeRemaining = $session->time_remaining;
        if ($session->status === 'en_cours') {
            $elapsed = \Carbon\Carbon::parse($session->updated_at)->diffInSeconds(now());
            $actualTimeRemaining = max(0, $actualTimeRemaining - $elapsed);
        }

        return response()->json([
            'success' => true,
            'session' => [
                'id' => $session->id,
                'status' => $session->status,
                'time_remaining' => $actualTimeRemaining,
                'winner_id' => $session->winner_id,
                'abandoned_by' => $session->abandoned_by,
            ],
            'players' => $playerList,
            'solved_records' => $solvedData->whereNotNull('solved_at')->map(function($record) {
                return [
                    'user_id' => $record->user_id,
                    'enigma_id' => $record->enigma_id,
                    'points' => (int)$record->points,
                    'solved_at' => $record->solved_at,
                ];
            })->values()->all(),
        ]);
    }
}

