<?php

namespace App\Http\Controllers;

use App\Models\Environment;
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
        ]);

        $temporaryPassword = Str::random(10);

        $mairie = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($temporaryPassword),
            'role' => 'mairie',
            'password_changed' => false,
        ]);

        Environment::create([
            'name' => $request->environment_name,
            'data_retention_days' => $request->data_retention_days,
            'conclusion_message' => $request->conclusion_message,
            'mairie_id' => $mairie->id,
        ]);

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
        ]);

        $mairie->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        $environment = $mairie->environments->first();
        if ($environment) {
            $environment->update([
                'name' => $request->environment_name,
                'data_retention_days' => $request->data_retention_days,
                'conclusion_message' => $request->conclusion_message,
            ]);
        }

        return redirect()->route('admin.dashboard')
            ->with('success', 'Mairie mise à jour avec succès.');
    }

    public function destroy(User $mairie)
    {
        $mairie->delete();
        return redirect()->route('admin.dashboard')
            ->with('success', 'Mairie supprimée avec succès.');
    }
}
