<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Environment;
use App\Models\Enigma;
use App\Models\Location;
use App\Models\Team;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Carbon\Carbon;

class MairieController extends Controller
{
    /**
     * Affichage du Tableau de bord Mairie avec statistiques des liens générés
     */
    public function dashboard(Request $request)
    {
        // 1. Récupérer l'ID de la mairie connectée
        $mairieId = $request->user()->id;
        $cityName = $request->user()->name ?? 'Ma Ville'; 

        // 2. Récupérer les invitations (Jointure : invitations -> environments)
        $invitations = DB::table('invitations')
            ->join('environments', 'invitations.environment_id', '=', 'environments.id')
            ->where('environments.mairie_id', $mairieId) 
            ->select(
                'invitations.id',
                'invitations.token',
                'invitations.uses_count',
                'invitations.created_at',
                'environments.name as environment_name'
            )
            ->orderBy('invitations.created_at', 'desc')
            ->get()
            ->map(function ($invite) {
                return [
                    'id' => $invite->id,
                    'token' => $invite->token,
                    'uses_count' => $invite->uses_count,
                    'environment_name' => $invite->environment_name,
                    //  Sécurisation de la date avec Carbon pour éviter les bugs d'encodage JSON
                    'created_at' => $invite->created_at ? Carbon::parse($invite->created_at)->format('d/m/Y H:i') : '—',
                    'url' => url("/game/{$invite->token}"),
                ];
            });

        // 3. Calculer les statistiques globales des scans de liens
        $totalScans = $invitations->sum('uses_count');

        // 4. Récupérer les 3 derniers lieux (Jointure : locations -> environments)
        $recentLocations = DB::table('locations')
            ->join('environments', 'locations.environment_id', '=', 'environments.id')
            ->where('environments.mairie_id', $mairieId)
            ->select('locations.*')
            ->orderBy('locations.created_at', 'desc')
            ->limit(3)
            ->get()
            ->map(function ($location) {
                // 🚀 Nettoyage forcé des chaînes de caractères pour éliminer les caractères UTF-8 corrompus
                return [
                    'id' => $location->id,
                    'name' => mb_convert_encoding($location->name, 'UTF-8', 'UTF-8'),
                    'order' => $location->order,
                    'description' => mb_convert_encoding($location->description, 'UTF-8', 'UTF-8'),
                    'coordinates' => isset($location->coordinates) ? $location->coordinates : true, // Fallback pour ton affichage de statut
                ];
            });

        // 5. Envoyer TOUTES les données attendues par Mairie/Dashboard.vue
  
    
        $mairie = Auth::user();         
        $environments = $mairie->environments;
        $environmentIds = $environments->pluck('id');

        $totalLocations = Location::whereIn('environment_id', $environmentIds)->count();
        $totalEnigmas = Enigma::whereIn('location_id', Location::whereIn('environment_id', $environmentIds)->pluck('id'))->count();
        $totalTeams = Team::whereIn('creator_id', $environmentIds)->count();

        return Inertia::render('Mairie/Dashboard', [
                  'environments' => $environments,
            'city' => mb_convert_encoding($cityName, 'UTF-8', 'UTF-8'),
            'recentLocations' => $recentLocations,
            'invitations' => $invitations,
            
            'stats' => [
                // Compte des lieux de la mairie
                'locations' => DB::table('locations')
                    ->join('environments', 'locations.environment_id', '=', 'environments.id')
                    ->where('environments.mairie_id', $mairieId)
                    ->count(),
                
                // Compte des énigmes de la mairie (Jointure : enigmas -> locations -> environments)
                'enigmas' => DB::table('enigmas')
                    ->join('locations', 'enigmas.location_id', '=', 'locations.id')
                    ->join('environments', 'locations.environment_id', '=', 'environments.id')
                    ->where('environments.mairie_id', $mairieId)
                    ->count(),
                
                'players' => DB::table('game_sessions')->count(), 
                'totalLocations' => $totalLocations,
                'totalEnigmas' => $totalEnigmas,
                'totalTeams' => $totalTeams,
            ],
            
            // Nouvelle prop Bento dédiée au total des scans WhatsApp
            'statsFromMairieController' => [
                'total_invitations_uses' => $totalScans,
                'active_links_count' => $invitations->count(),
            ],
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