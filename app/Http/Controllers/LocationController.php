<?php

namespace App\Http\Controllers;

use App\Models\Enigma;
use App\Models\Environment;
use App\Models\Location;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class LocationController extends Controller
{
    /**
     * Afficher le formulaire de création de lieu (Mairie)
     */

    
    public function create(): Response
    {
        return Inertia::render('Mairie/Locations/Create');
    }

    /**
     * Sauvegarder un nouveau lieu pour l'environnement de la mairie
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'order' => ['required', 'integer'],
            'description' => ['required', 'string', 'max:500'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        // On récupère automatiquement l'environnement de la mairie connectée
        $environment = Environment::where('mairie_id', Auth::id())->firstOrFail();

        $environment->locations()->create([
            'name' => $validated['name'],
            'order' => $validated['order'],
            'description' => $validated['description'],
            // Utilisation du nom exact de ta colonne : coordinates
            'location' => DB::raw("ST_GeomFromText('POINT({$validated['longitude']} {$validated['latitude']})', 4326)"),
        ]);

        return redirect()
            ->route('mairie.dashboard')
            ->with('success', 'Lieu créé avec succès.');
    }

    /**
     * Afficher le formulaire de création d'énigme (Mairie)
     */
    public function createEnigma(): Response
    {
        // Récupère l'environnement de la mairie pour n'afficher que ses lieux
      try {
          $environment = Environment::where('mairie_id', Auth::id())->firstOrFail();
        $locations = Location::where('environment_id', $environment->id)
            ->select('id', 'name')
            ->get();

        return Inertia::render('Mairie/Enigmas/Create', [
            'locations' => $locations
        ]);
      } catch (\Throwable $th) {
        dd($th);
      }
    }

    /**
     * Sauvegarder l'énigme en base de données
     */
    public function storeEnigma(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'location_id' => ['required', 'integer', 'exists:locations,id'],
            'difficulty' => ['required', 'string'],
            'question_text' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'hint_text' => ['nullable', 'string'],
            'hints' => ['nullable', 'array'],
            'hints.*' => ['nullable', 'string'],
        ]);

        Enigma::create([
            'location_id' => $validated['location_id'],
            'difficulty' => $validated['difficulty'],
            'question_text' => $validated['question_text'],
            'description' => $validated['description'] ?? null,
            'hint_text' => $validated['hint_text'] ?? null,
            'hints' => $validated['hints'] ?? null,
            'question_image' => 'images/enigmas/default.jpg',
        ]);

        return redirect()
            ->route('mairie.enigmas')
            ->with('success', 'Énigme créée avec succès.');
    }

    /**
     * Ton système Anti-Cheat de validation GPS (Inchangé, garde tes paramètres exacts)
     */
    public function validatePosition(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'location_id' => ['required', 'integer', 'exists:locations,id'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        $location = Location::with('enigmas')->findOrFail($validated['location_id']);

        $distance = DB::table('locations')
            ->where('id', $location->id)
            ->selectRaw(
                "ST_Distance_Sphere(coordinates, ST_GeomFromText(CONCAT('POINT(', ?, ' ', ?, ')'))) as distance",
                [$validated['longitude'], $validated['latitude']]
            )
            ->value('distance');

        if ($distance !== null && $distance <= 10) {
            return response()->json([
                'success' => true,
                'description' => $location->description,
                'photos' => $location->photos ?? [],
                'distance' => $distance,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Position trop éloignée du lieu attendu.',
            'options' => ['demander_indice', 'voir_solution', 'sauter'],
            'distance' => $distance,
        ], 422);
    }
}
