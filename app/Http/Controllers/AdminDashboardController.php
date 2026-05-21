<?php

namespace App\Http\Controllers;

use App\Models\Environment;
use App\Models\Location;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Inertia\Inertia;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $mairies = User::where('role', 'mairie')->with('environments')->get();
        $totalPlayers = User::where('role', 'joueur')->count();
        $totalEnvironments = Environment::count();

        return Inertia::render('Admin/Dashboard', [
            'mairies' => $mairies,
            'stats' => [
                'totalMairies' => $mairies->count(),
                'totalPlayers' => $totalPlayers,
                'totalEnvironments' => $totalEnvironments,
            ]
        ]);
    }

    public function users()
    {
        $users = User::with('environments')->get();
        return Inertia::render('Admin/Users', [
            'users' => $users,
        ]);
    }

    public function mairies()
    {
        $mairies = User::where('role', 'mairie')->with('environments')->get();
        return Inertia::render('Admin/Mairies/Index', [
            'mairies' => $mairies,
        ]);
    }

    public function cities()
    {
        $locations = Location::with('environment')->get();
        $environments = Environment::with('mairie')->get();
        return Inertia::render('Admin/Cities', [
            'locations' => $locations,
            'environments' => $environments,
        ]);
    }

    public function analytics()
    {
        $totalUsers = User::count();
        $totalMairies = User::where('role', 'mairie')->count();
        $totalPlayers = User::where('role', 'joueur')->count();
        $totalEnvironments = Environment::count();
        $totalLocations = Location::count();

        $usersByMonth = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i)->format('Y-m');
            $usersByMonth[$month] = User::whereYear('created_at', now()->subMonths($i)->year)
                ->whereMonth('created_at', now()->subMonths($i)->month)
                ->count();
        }

        return Inertia::render('Admin/Analytics', [
            'stats' => [
                'totalUsers' => $totalUsers,
                'totalMairies' => $totalMairies,
                'totalPlayers' => $totalPlayers,
                'totalEnvironments' => $totalEnvironments,
                'totalLocations' => $totalLocations,
            ],
            'usersByMonth' => $usersByMonth,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Mairies/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'environment_name' => ['required', 'string', 'max:150'],
            'data_retention_days' => ['required', 'integer', 'min:1'],
            'conclusion_message' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $temporaryPassword = 'password';

        $mairie = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($temporaryPassword),
            'role' => 'mairie',
            'password_changed' => false,
        ]);

        $environmentData = [
            'name' => $request->environment_name,
            'data_retention_days' => $request->data_retention_days,
            'conclusion_message' => $request->conclusion_message,
            'mairie_id' => $mairie->id,
        ];

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('environments', 'public');
            $environmentData['image_path'] = $path;
        }

        Environment::create($environmentData);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Mairie créée avec succès. Mot de passe temporaire : ' . $temporaryPassword);
    }

    public function edit(User $mairie)
    {
        $mairie->load('environments');
        $environment = $mairie->environments->first();

        return Inertia::render('Admin/Mairies/Edit', [
            'mairie' => $mairie,
            'environment' => $environment,
        ]);
    }

    public function update(Request $request, User $mairie)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $mairie->id],
            'environment_name' => ['required', 'string', 'max:150'],
            'data_retention_days' => ['required', 'integer', 'min:1'],
            'conclusion_message' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $mairie->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        $environment = $mairie->environments->first();
        if ($environment) {
            $environmentData = [
                'name' => $request->environment_name,
                'data_retention_days' => $request->data_retention_days,
                'conclusion_message' => $request->conclusion_message,
            ];

            if ($request->hasFile('image')) {
                if ($environment->image_path && \Storage::disk('public')->exists($environment->image_path)) {
                    \Storage::disk('public')->delete($environment->image_path);
                }
                $path = $request->file('image')->store('environments', 'public');
                $environmentData['image_path'] = $path;
            }

            $environment->update($environmentData);
        }

        return redirect()->route('admin.dashboard')
            ->with('success', 'Mairie mise à jour avec succès.');
    }

    public function destroy(User $mairie)
    {
        $mairie->environments()->delete();
        $mairie->delete();
        return redirect()->route('admin.dashboard')
            ->with('success', 'Mairie supprimée avec succès.');
    }
}
