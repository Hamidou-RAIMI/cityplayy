<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Api\GameController; // Import unique et correct pour le jeu
use App\Http\Controllers\CityDashboardController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MairieController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// -------------------------------------------------------------
// PAGES PUBLIQUES
// -------------------------------------------------------------
Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('welcome');
Route::get('/index', [PublicController::class, 'index'])->name('public.index');
Route::get('/ville/{id}', [PublicController::class, 'showCity'])->name('public.city.show');

// Servir les fichiers de storage sans lien symbolique
Route::get('/storage/{path}', function ($path) {
    $fullPath = storage_path('app/public/' . $path);
    if (!file_exists($fullPath)) {
        abort(404);
    }
    return response()->file($fullPath);
})->where('path', '.*');

// -------------------------------------------------------------
// ESPACE JOUEUR (Protégé par le rôle joueur)
// -------------------------------------------------------------
Route::middleware(['auth', '2fa.verified', 'check.role:joueur'])->group(function () {

    // Navigation générale (Web / Inertia)
    Route::get('/home', [PlayerController::class, 'homeplayer'])->name('player.home');

    Route::get('/dashboard', function () {
        return Inertia::render('Player/Dashboard');
    })->name('player.dashboard');

    Route::get('/map', [PlayerController::class, 'map'])->name('player.map');
    Route::get('/enigmes', [PlayerController::class, 'enigmas'])->name('player.enigmas');
    Route::get('/equipe', [PlayerController::class, 'team'])->name('player.team');
    Route::get('/classement', [PlayerController::class, 'ranking'])->name('player.ranking');
    Route::get('/notifications', [PlayerController::class, 'notifications'])->name('player.notifications');
    Route::get('/profil', [PlayerController::class, 'profile'])->name('player.profile');
    Route::post('/profil/photo', [PlayerController::class, 'updatePhoto'])->name('player.profile.photo.update');
    Route::delete('/profil/photo', [PlayerController::class, 'deletePhoto'])->name('player.profile.photo.delete');
    Route::get('/historique', [PlayerController::class, 'history'])->name('player.history');
    Route::get('/palmares', [PlayerController::class, 'trophies'])->name('player.trophies');
    Route::get('/game', [PlayerController::class, 'home'])->name('player.game');

    // 1. Quand le joueur clique sur le lien WhatsApp de la mairie (Rendu Inertia via joinGame)
    Route::get('/game/{token}', [GameController::class, 'joinGame'])->name('player.game');

    // 2. Route par défaut si l'accès à la page de jeu se fait sans token
    Route::get('/game', function () {
        return Inertia::render('Player/ActiveGame');
    })->name('player.game.default');

    Route::get('/game/success', function () {
        return Inertia::render('Player/GameSuccess');
    })->name('player.success');

    Route::get('/api/villes', [App\Http\Controllers\Api\EnvironmentController::class, 'index'])->name('game.cities');
    Route::post('/api/game/start', [GameController::class, 'startGame'])->name('game.start');
    Route::post('/api/game/verify', [GameController::class, 'checkPosition'])->name('game.verify');
    Route::post('/api/game/end', [GameController::class, 'pauseOrTerminate'])->name('game.end');
    Route::get('/api/game/session/{id}/status', [GameController::class, 'getSessionStatus'])->name('game.status');
    
    // Routes pour le jeu en équipe (Session Web)
    Route::post('/api/team/create', [TeamController::class, 'store'])->name('team.create');
    Route::post('/api/team/join', [TeamController::class, 'joinByInviteToken'])->name('team.join');
    Route::get('/api/team/active', [TeamController::class, 'getActiveTeam'])->name('team.active');
});

// -------------------------------------------------------------
// ESPACE SUPER ADMIN
// -------------------------------------------------------------
Route::middleware(['auth', '2fa.verified', 'check.role:super_admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/mairies', [AdminDashboardController::class, 'mairies'])->name('admin.mairies.index');
    Route::get('/admin/mairies/create', [AdminDashboardController::class, 'create'])->name('admin.mairies.create');
    Route::post('/admin/mairies', [AdminDashboardController::class, 'store'])->name('admin.mairies.store');
    Route::get('/admin/mairies/{mairie}/edit', [AdminDashboardController::class, 'edit'])->name('admin.mairies.edit');
    Route::put('/admin/mairies/{mairie}', [AdminDashboardController::class, 'update'])->name('admin.mairies.update');
    Route::delete('/admin/mairies/{mairie}', [AdminDashboardController::class, 'destroy'])->name('admin.mairies.destroy');

    Route::get('/admin/utilisateurs', [AdminDashboardController::class, 'users'])->name('admin.users');
    Route::get('/admin/villes', [AdminDashboardController::class, 'cities'])->name('admin.cities');
    Route::get('/admin/jeux-globaux', function () { return Inertia::render('Admin/GlobalGames'); })->name('admin.global-games');
    Route::get('/admin/abonnements', function () { return Inertia::render('Admin/Subscriptions'); })->name('admin.subscriptions');
    Route::get('/admin/analytics', [AdminDashboardController::class, 'analytics'])->name('admin.analytics');
    Route::get('/admin/securite', function () { return Inertia::render('Admin/Security'); })->name('admin.security');
    Route::get('/admin/parametres', function () { return Inertia::render('Admin/Settings'); })->name('admin.settings');
});

// -------------------------------------------------------------
// ESPACE MAIRIE
// -------------------------------------------------------------
Route::middleware(['auth', 'check.role:mairie'])->group(function () {

    // 1. Route de changement de mot de passe (Hors middleware force pour éviter les boucles infinies)
    Route::get('/mairie/password-change', [CityDashboardController::class, 'showPasswordChangeForm'])->name('mairie.password.change');
    Route::post('/mairie/password-change', [CityDashboardController::class, 'updatePassword'])->name('mairie.password.update');

    // 2. Toutes les autres routes de la mairie strictement sécurisées
    Route::middleware(['force.password.change'])->group(function () {
        Route::get('/mairie/dashboard', [MairieController::class, 'dashboard'])->name('mairie.dashboard');
        Route::get('/mairie/lieux', [MairieController::class, 'locations'])->name('mairie.locations');
        Route::get('/mairie/enigmes', [MairieController::class, 'enigmas'])->name('mairie.enigmas');
        Route::get('/mairie/parcours', [MairieController::class, 'games'])->name('mairie.games');
        Route::get('/mairie/joueurs', [MairieController::class, 'players'])->name('mairie.players');
        Route::get('/mairie/trophies', [MairieController::class, 'trophies'])->name('mairie.trophies');
        Route::post('/mairie/trophies', [MairieController::class, 'storeTrophy'])->name('mairie.trophies.store');
        Route::put('/mairie/trophies/{trophy}', [MairieController::class, 'updateTrophy'])->name('mairie.trophies.update');
        Route::delete('/mairie/trophies/{trophy}', [MairieController::class, 'destroyTrophy'])->name('mairie.trophies.destroy');
        Route::get('/mairie/equipes', [MairieController::class, 'teams'])->name('mairie.teams');
        Route::get('/mairie/evenements', [MairieController::class, 'events'])->name('mairie.events');
        Route::get('/mairie/analytics', [MairieController::class, 'analytics'])->name('mairie.analytics');
        Route::get('/mairie/signalements', [MairieController::class, 'reports'])->name('mairie.reports');
        Route::get('/mairie/parametres', [MairieController::class, 'settings'])->name('mairie.settings');

        Route::get('/mairie/locations/create', [LocationController::class, 'create'])->name('mairie.locations.create');
        Route::get('/mairie/locations/{id}/edit', [LocationController::class, 'edit'])->name('mairie.locations.edit');
        Route::post('/mairie/locations', [LocationController::class, 'store'])->name('mairie.locations.store');
        Route::put('/mairie/locations/{id}', [LocationController::class, 'update'])->name('mairie.locations.update');
        Route::delete('/mairie/locations/{id}', [LocationController::class, 'destroy'])->name('mairie.locations.destroy');
        Route::get('/mairie/enigmas/create', [LocationController::class, 'createEnigma'])->name('mairie.enigmas.create');
        Route::post('/mairie/enigmas', [LocationController::class, 'storeEnigma'])->name('mairie.enigmas.store');
        Route::get('/mairie/enigmas/{id}/edit', [LocationController::class, 'editEnigma'])->name('mairie.enigmas.edit');
        Route::put('/mairie/enigmas/{id}', [LocationController::class, 'updateEnigma'])->name('mairie.enigmas.update');
        Route::delete('/mairie/enigmas/{id}', [LocationController::class, 'destroyEnigma'])->name('mairie.enigmas.destroy');

        // Génération de l'invitation unique
        Route::post('/mairie/invitations', [TeamController::class, 'generateInvite'])->name('mairie.invitations.generate');
        Route::post('/mairie/invitations/bulk-share', [MairieController::class, 'bulkShareInvitation'])->name('mairie.invitations.bulk-share');
    });
});

require __DIR__.'/auth.php';
