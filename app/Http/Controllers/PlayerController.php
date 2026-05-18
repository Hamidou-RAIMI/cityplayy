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
        $environments = Environment::with('locations.enigmas')->get();
        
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
