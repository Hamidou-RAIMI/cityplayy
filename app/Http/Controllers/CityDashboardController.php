<?php

namespace App\Http\Controllers;

use App\Models\Environment;
use App\Models\Location;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class CityDashboardController extends Controller
{
    /**
     * Affiche le tableau de bord de la Mairie.
     */
    public function index()
    {
        // Récupérer l'environnement lié à cette mairie
        $environment = Environment::where('mairie_id', Auth::id())->firstOrFail();

        // Compter les lieux et les énigmes rattachées
        $locationsCount = Location::where('environment_id', $environment->id)->count();
        
        $enigmasCount = DB::table('enigmas')
            ->join('locations', 'enigmas.location_id', '=', 'locations.id')
            ->where('locations.environment_id', $environment->id)
            ->count();

        // Récupérer les 3 derniers lieux ajoutés
        $recentLocationsRaw = Location::where('environment_id', $environment->id)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();
            

        
        $recentLocations = $recentLocationsRaw->map(function ($location) {

            return [
                'id' => $location->id,
                'name' => mb_convert_encoding($location->name, 'UTF-8', 'UTF-8'),
                'description' => $location->description ? mb_convert_encoding(substr($location->description, 0, 100), 'UTF-8', 'UTF-8') . '...' : null,
                'created_at' => $location->created_at ? $location->created_at->format('d/m/Y') : null,
            ];
        });

        // 4. Rendu propre pour Inertia
        return Inertia::render('Mairie/Dashboard', [
            'city' => mb_convert_encoding($environment->name, 'UTF-8', 'UTF-8'),
            'stats' => [
                'locations' => $locationsCount,
                'enigmas' => $enigmasCount,
                'players' => 142, 
            ],
            'recentLocations' => $recentLocations
        ]);
    }

    /**
     * Formulaire de changement de mot de passe forcé.
     */
    public function showPasswordChangeForm()
    {
        return Inertia::render('Mairie/Auth/PasswordChange'); 
    }

    /**
     * Traitement du changement de mot de passe.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::find(Auth::id());
        $user->update([
            'password' => Hash::make($request->password),
            'password_changed' => true,
        ]);

        return redirect()->route('mairie.dashboard');
    }
}
