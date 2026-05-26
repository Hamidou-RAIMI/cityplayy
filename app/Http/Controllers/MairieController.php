<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Environment;
use App\Models\Enigma;
use App\Models\Location;
use App\Models\Team;
use App\Models\Trophy;
use App\Notifications\GameInvitationNotification;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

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
            ->select('locations.id', 'locations.name', 'locations.order', 'locations.description', 'locations.created_at')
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
                    'coordinates' => true, // On sait qu'elles existent si elles sont en base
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
                
                'players' => \App\Models\GameSession::whereIn('environment_id', $environmentIds)->distinct('user_id')->count('user_id'), 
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
        $environmentIds = $mairie->environments->pluck('id');
        
        $teams = Team::whereIn('environment_id', $environmentIds)
            ->with(['environment', 'users', 'creator'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($team) {
                return [
                    'id' => $team->id,
                    'name' => $team->name,
                    'environment_name' => $team->environment->name,
                    'creator_name' => $team->creator->name,
                    'members_count' => $team->users->count(),
                    'members' => $team->users->map(function($user) {
                        return [
                            'name' => $user->name,
                            'email' => $user->email,
                            'profile_photo_url' => $user->profile_photo_url,
                        ];
                    }),
                    'date' => $team->created_at->format('d/m/Y'),
                ];
            });

        return Inertia::render('Mairie/Teams', [
            'teams' => $teams,
        ]);
    }

    public function players()
    {
        $mairie = Auth::user();
        $environmentIds = $mairie->environments->pluck('id');

        // Récupérer les sessions de jeu liées aux environnements de cette mairie
        $sessions = \App\Models\GameSession::whereIn('environment_id', $environmentIds)
            ->with(['user', 'environment'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($session) use ($mairie) {
                // Trophées gagnés par cet utilisateur pour CETTE mairie
                $earnedTrophies = $session->user->trophies()
                    ->where('mairie_id', $mairie->id)
                    ->get();

                return [
                    'id' => $session->id,
                    'player_name' => $session->user->name,
                    'player_email' => $session->user->email,
                    'player_photo_url' => $session->user->profile_photo_url,
                    'environment_name' => $session->environment->name,
                    'mode' => $session->mode,
                    'score' => $session->score,
                    'solved_count' => $session->solved_count,
                    'abandoned_count' => $session->abandoned_count,
                    'status' => $session->status,
                    'date' => $session->created_at->format('d/m/Y H:i'),
                    'trophies' => $earnedTrophies,
                    'total_mairie_points' => DB::table('enigma_user')
                        ->join('game_sessions', 'enigma_user.session_id', '=', 'game_sessions.id')
                        ->where('enigma_user.user_id', $session->user_id)
                        ->where('game_sessions.environment_id', $session->environment_id)
                        ->sum('enigma_user.points'),
                ];
            });

        return Inertia::render('Mairie/Players', [
            'sessions' => $sessions,
        ]);
    }

    public function trophies()
    {
        $mairie = Auth::user();
        $trophies = Trophy::where('mairie_id', $mairie->id)
            ->orWhereNull('mairie_id') // Inclure les trophées globaux
            ->orderBy('min_points', 'asc')
            ->get();

        return Inertia::render('Mairie/Trophies', [
            'trophies' => $trophies,
        ]);
    }

    public function storeTrophy(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'min_points' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('trophies', 'public');
        }

        Trophy::create([
            'mairie_id' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'min_points' => $validated['min_points'],
            'image_path' => $imagePath,
        ]);

        return back()->with('success', 'Trophée créé avec succès.');
    }

    public function updateTrophy(Request $request, Trophy $trophy)
    {
        // Vérifier que le trophée appartient à la mairie
        if ($trophy->mairie_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'min_points' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = [
            'title' => $validated['title'],
            'description' => $validated['description'],
            'min_points' => $validated['min_points'],
        ];

        if ($request->hasFile('image')) {
            if ($trophy->image_path) {
                Storage::disk('public')->delete($trophy->image_path);
            }
            $data['image_path'] = $request->file('image')->store('trophies', 'public');
        }

        $trophy->update($data);

        return back()->with('success', 'Trophée mis à jour avec succès.');
    }

    public function destroyTrophy(Trophy $trophy)
    {
        if ($trophy->mairie_id !== Auth::id()) {
            abort(403);
        }

        if ($trophy->image_path) {
            Storage::disk('public')->delete($trophy->image_path);
        }

        $trophy->delete();

        return back()->with('success', 'Trophée supprimé avec succès.');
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

    public function bulkShareInvitation(Request $request)
    {
        $request->validate([
            'url' => 'required|url',
        ]);

        $mairie = Auth::user();
        $cityName = $mairie->name;

        // Récupérer tous les utilisateurs ayant le rôle 'joueur'
        $players = User::where('role', 'joueur')->get();

        if ($players->isEmpty()) {
            return back()->with('error', 'Aucun joueur trouvé pour le partage.');
        }

        Notification::send($players, new GameInvitationNotification($request->url, $cityName));

        return back()->with('success', "L'invitation a été envoyée à tous les joueurs (" . $players->count() . ").");
    }

    public function settings()
    {
        return Inertia::render('Mairie/Settings');
    }
}