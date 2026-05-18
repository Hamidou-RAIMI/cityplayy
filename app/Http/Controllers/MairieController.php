<?php

namespace App\Http\Controllers;

use App\Models\Environment;
use App\Models\Enigma;
use App\Models\Location;
use App\Models\Team;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class MairieController extends Controller
{
    public function dashboard()
    {
        $mairie = Auth::user();
        $environments = $mairie->environments;
        $environmentIds = $environments->pluck('id');

        $totalLocations = Location::whereIn('environment_id', $environmentIds)->count();
        $totalEnigmas = Enigma::whereIn('location_id', Location::whereIn('environment_id', $environmentIds)->pluck('id'))->count();
        $totalTeams = Team::whereIn('creator_id', $environmentIds)->count();

        return Inertia::render('Mairie/Dashboard', [
            'environments' => $environments,
            'stats' => [
                'totalLocations' => $totalLocations,
                'totalEnigmas' => $totalEnigmas,
                'totalTeams' => $totalTeams,
            ]
        ]);
    }

    public function locations()
    {
        $mairie = Auth::user();
        $environments = $mairie->environments;
        $environmentIds = $environments->pluck('id');
        $locations = Location::whereIn('environment_id', $environmentIds)->with('environment')->get();

        return Inertia::render('Mairie/Locations', [
            'locations' => $locations,
            'environments' => $environments,
        ]);
    }

    public function enigmas()
    {
        $mairie = Auth::user();
        $environments = $mairie->environments;
        $environmentIds = $environments->pluck('id');
        $locations = Location::whereIn('environment_id', $environmentIds)->get();
        $locationIds = $locations->pluck('id');
        $enigmas = Enigma::whereIn('location_id', $locationIds)->with('location')->get();

        return Inertia::render('Mairie/Enigmas', [
            'enigmas' => $enigmas,
            'locations' => $locations,
        ]);
    }

    public function games()
    {
        $mairie = Auth::user();
        $environments = $mairie->environments;

        return Inertia::render('Mairie/Games', [
            'environments' => $environments,
        ]);
    }

    public function teams()
    {
        $mairie = Auth::user();
        $environments = $mairie->environments;
        $environmentIds = $environments->pluck('id');
        $teams = Team::whereIn('environment_id', $environmentIds)->with('environment', 'members')->get();

        return Inertia::render('Mairie/Teams', [
            'teams' => $teams,
        ]);
    }

    public function events()
    {
        return Inertia::render('Mairie/Events');
    }

    public function analytics()
    {
        $mairie = Auth::user();
        $environments = $mairie->environments;
        $environmentIds = $environments->pluck('id');

        $totalLocations = Location::whereIn('environment_id', $environmentIds)->count();
        $totalEnigmas = Enigma::whereIn('location_id', Location::whereIn('environment_id', $environmentIds)->pluck('id'))->count();
        $totalTeams = Team::whereIn('environment_id', $environmentIds)->count();
        $totalPlayers = \App\Models\User::whereHas('teams', function($q) use ($environmentIds) {
            $q->whereIn('environment_id', $environmentIds);
        })->count();

        return Inertia::render('Mairie/Analytics', [
            'stats' => [
                'totalLocations' => $totalLocations,
                'totalEnigmas' => $totalEnigmas,
                'totalTeams' => $totalTeams,
                'totalPlayers' => $totalPlayers,
            ]
        ]);
    }

    public function reports()
    {
        return Inertia::render('Mairie/Reports');
    }

    public function settings()
    {
        return Inertia::render('Mairie/Settings');
    }
}
