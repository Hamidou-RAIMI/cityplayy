<?php

namespace App\Http\Controllers;

use App\Models\Environment;
use App\Models\Enigma;
use App\Models\GameSession;
use App\Models\Location;
use App\Models\Team;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class PlayerController extends Controller
{
    public function home()
    {
        $player = Auth::user();
        $environments = Environment::with('mairie', 'locations')->get();
        $playerTeams = $player->teams()->with('environment')->get();
        
        return Inertia::render('Player/Home', [
            'environments' => $environments,
            'playerTeams' => $playerTeams,
        ]);
    }

    public function homeplayer()
    {
        $player = Auth::user();
        
        $resolvedCount = \Illuminate\Support\Facades\DB::table('enigma_user')
            ->where('user_id', $player->id)
            ->whereNotNull('solved_at')
            ->where('points', '>', 0)
            ->count();

        $totalPoints = \Illuminate\Support\Facades\DB::table('enigma_user')
            ->where('user_id', $player->id)
            ->sum('points');
            
        $citiesExploredCount = \Illuminate\Support\Facades\DB::table('game_sessions')
            ->where('user_id', $player->id)
            ->distinct('environment_id')
            ->count('environment_id');
            
        $abandonedCount = \Illuminate\Support\Facades\DB::table('game_sessions')
            ->where('user_id', $player->id)
            ->sum('abandoned_count');

        $activeChallengesCount = \Illuminate\Support\Facades\DB::table('game_sessions')
            ->where('mode', 'challenge')
            ->where('status', 'en_cours')
            ->where(function ($query) use ($player) {
                $query->where('user_id', $player->id)
                      ->orWhere('id', $player->active_challenge_session_id);
            })
            ->count();

        return Inertia::render('Player/Homeplayer', [
            'userPseudo' => $player->name ?? $player->username ?? 'Aventurier',
            'levelBadge' => max(1, (int)floor($resolvedCount / 3) + 1),
            'citiesExplored' => (int)$citiesExploredCount,
            'puzzlesSolved' => (int)$resolvedCount,
            'abandonedCount' => (int)$abandonedCount,
            'activeChallenges' => (int)$activeChallengesCount,
            'totalPoints' => (int)$totalPoints
        ]);
    }

    public function map()
    {
        $environments = Environment::with('locations')->get();
        $locations = Location::with('environment')->get();
        
        return Inertia::render('Player/Map', [
            'environments' => $environments,
            'locations' => $locations,
        ]);
    }

    public function enigmas()
    {
        $player = Auth::user();
        
        // Récupérer les statuts des énigmes pour l'utilisateur courant
        $enigmaStatuses = \Illuminate\Support\Facades\DB::table('enigma_user')
            ->where('user_id', $player->id)
            ->select('enigma_id', 'status')
            ->get()
            ->keyBy('enigma_id');
        
        $environments = Environment::with('locations.enigmas')->get()->map(function ($env) use ($enigmaStatuses) {
            $firstLoc = $env->locations->sortBy('order')->first();
            $centerCoords = null;
            if ($firstLoc) {
                $locWithWkt = \Illuminate\Support\Facades\DB::table('locations')
                    ->where('id', $firstLoc->id)
                    ->selectRaw("ST_AsText(location) as location_wkt")
                    ->first();
                if ($locWithWkt && str_starts_with($locWithWkt->location_wkt, 'POINT(')) {
                    $point = trim(substr($locWithWkt->location_wkt, 6), ')');
                    $parts = explode(' ', $point);
                    if (count($parts) === 2) {
                        $centerCoords = [
                            'longitude' => (float)$parts[0],
                            'latitude' => (float)$parts[1],
                        ];
                    }
                }
            }
            $env->center_coords = $centerCoords;
            
            // Ajouter le statut à chaque énigme
            foreach ($env->locations as $loc) {
                foreach ($loc->enigmas as $enigma) {
                    $enigma->status = $enigmaStatuses->get($enigma->id)?->status ?? null;
                }
            }
            
            return $env;
        });
        
        return Inertia::render('Player/Enigmas', [
            'environments' => $environments,
        ]);
    }

    public function team()
    {
        $player = Auth::user();
        $teams = $player->teams()->with('environment', 'members')->get();
        $createdTeams = $player->createdTeams()->with('environment')->get();
        
        return Inertia::render('Player/Team', [
            'teams' => $teams,
            'createdTeams' => $createdTeams,
        ]);
    }

    public function ranking()
    {
        return Inertia::render('Player/Ranking');
    }

    public function notifications()
    {
        return Inertia::render('Player/Notifications');
    }

    public function profile()
    {
        $player = Auth::user();
        
        return Inertia::render('Player/Profile', [
            'player' => $player,
        ]);
    }

    public function history()
    {
        $player = Auth::user();
        
        $gameSessions = \Illuminate\Support\Facades\DB::table('game_sessions')
            ->where('user_id', $player->id)
            ->leftJoin('environments', 'game_sessions.environment_id', '=', 'environments.id')
            ->select(
                'game_sessions.*',
                'environments.name as city_name',
                \Illuminate\Support\Facades\DB::raw('
                    CASE 
                        WHEN game_sessions.status = "en_cours" THEN "En cours"
                        WHEN game_sessions.status = "termine" THEN "Terminé"
                        WHEN game_sessions.status = "pause" THEN "En pause"
                        ELSE game_sessions.status
                    END as status_label
                ')
            )
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($session) {
                $session->success_ratio = $session->total_steps > 0 
                    ? round(($session->solved_count / $session->total_steps) * 100, 1) 
                    : 0;
                $session->time_played = $session->time_remaining 
                    ? gmdate('H:i:s', ($session->time_remaining > 0 ? (3600 - $session->time_remaining) : 3600)) 
                    : '00:00:00';
                return $session;
            });

        return Inertia::render('Player/History', [
            'gameSessions' => $gameSessions,
        ]);
    }
}
