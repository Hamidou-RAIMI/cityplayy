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
            ->count();
            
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
            'activeChallenges' => (int)$activeChallengesCount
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
        $environments = Environment::with('locations.enigmas')->get()->map(function ($env) {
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
}
