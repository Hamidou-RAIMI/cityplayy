<?php

namespace App\Http\Controllers;

use App\Models\Environment;
use App\Models\Enigma;
use App\Models\GameSession;
use App\Models\Location;
use App\Models\Team;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class PlayerController extends Controller
{
    public function profile()
    {
        $player = Auth::user();
        return Inertia::render('Player/Profile', [
            'user' => $player
        ]);
    }

    /**
     * Update the user's profile photo.
     */
    public function updatePhoto(Request $request): RedirectResponse
    {
        $request->validate([
            'photo' => ['required', 'image', 'max:2048'],
        ]);

        $user = $request->user();

        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        $path = $request->file('photo')->store('profile-photos', 'public');
        $user->update(['profile_photo_path' => $path]);

        return back()->with('success', 'Photo de profil mise à jour.');
    }

    /**
     * Delete the user's profile photo.
     */
    public function deletePhoto(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
            $user->update(['profile_photo_path' => null]);
        }

        return back()->with('success', 'Photo de profil supprimée.');
    }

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
        $user = Auth::user();
        $environments = Environment::with('locations.enigmas')->get()->map(function ($env) use ($user) {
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
            
            // Ajouter le statut pour chaque énigme
            $env->locations->each(function ($location) use ($user) {
                $location->enigmas->each(function ($enigma) use ($user) {
                    $enigma->status = $enigma->getStatusForUser($user->id);
                    $enigma->status_label = $enigma->getStatusLabel($enigma->status);
                    $enigma->status_color = $enigma->getStatusColor($enigma->status);
                });
            });
            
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

    public function trophies()
    {
        $player = Auth::user();
        
        // Trophées obtenus par le joueur
        $earnedTrophies = $player->trophies()
            ->with('mairie')
            ->get();

        // On récupère aussi les trophées disponibles pour les villes où il a joué
        $environmentIds = \App\Models\GameSession::where('user_id', $player->id)
            ->distinct('environment_id')
            ->pluck('environment_id');
        
        $mairieIds = \App\Models\Environment::whereIn('id', $environmentIds)
            ->pluck('mairie_id');

        $availableTrophies = \App\Models\Trophy::whereIn('mairie_id', $mairieIds)
            ->orWhereNull('mairie_id')
            ->with('mairie')
            ->orderBy('min_points', 'asc')
            ->get();

        return Inertia::render('Player/Trophies', [
            'earnedTrophies' => $earnedTrophies,
            'availableTrophies' => $availableTrophies,
        ]);
    }
}
