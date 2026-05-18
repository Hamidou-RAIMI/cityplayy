<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Api\GameController as ApiGameController;
use App\Http\Controllers\CityDashboardController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;


Route::get('/', function () {
    return Inertia::render('Welcome');
});

require __DIR__.'/auth.php';

// -------------------------------------------------------------
// ESPACE JOUEUR (Mobile) - Fichiers dans Pages/player/
// -------------------------------------------------------------
Route::middleware(['auth'])->group(function () {
    
    
    Route::get('/dashboard', function () {
        return Inertia::render('Player/Dashboard');
    })->name('player.dashboard');

    Route::get('/home', function () {
        return Inertia::render('Player/Homeplayer'); 
    })->name('player.home');

    Route::get('/game', function () {
        return Inertia::render('Player/ActiveGame');
    })->name('player.game');

    Route::get('/game/success', function () {
        return Inertia::render('Player/GameSuccess');
    })->name('player.success');

    Route::post('/api/game/start', [ApiGameController::class, 'startGame'])->name('game.start');
    Route::post('/api/game/verify', [ApiGameController::class, 'verifyLocation'])->name('game.verify');
});

// -------------------------------------------------------------
// ESPACE SUPER ADMIN
// -------------------------------------------------------------
Route::middleware(['auth', 'check.role:super_admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/admin/mairies/create', [AdminDashboardController::class, 'create'])
        ->name('admin.mairies.create');

    Route::post('/admin/mairies', [AdminDashboardController::class, 'store'])
        ->name('admin.mairies.store');
});

// -------------------------------------------------------------
// ESPACE MAIRIE
// -------------------------------------------------------------
Route::middleware(['auth', 'check.role:mairie'])->group(function () {
    
    //  Route de changement de mot de passe
    Route::get('/mairie/password-change', [CityDashboardController::class, 'showPasswordChangeForm'])
        ->name('mairie.password.change');
        
    Route::post('/mairie/password-change', [CityDashboardController::class, 'updatePassword'])
        ->name('mairie.password.update');

    //  Toutes les autres routes de la mairie, strictement protégées
    Route::middleware(['force.password.change'])->group(function () {
        Route::get('/mairie/dashboard', [CityDashboardController::class, 'index'])
            ->name('mairie.dashboard');

        Route::get('/mairie/locations/create', [LocationController::class, 'create'])
            ->name('mairie.locations.create');

        Route::post('/mairie/locations', [LocationController::class, 'store'])
            ->name('mairie.locations.store');

        Route::get('/mairie/enigmas/create', [LocationController::class, 'createEnigma'])
            ->name('mairie.enigmas.create');

        Route::post('/mairie/enigmas', [LocationController::class, 'storeEnigma'])
            ->name('mairie.enigmas.store');

        Route::post('/mairie/invitations', [TeamController::class, 'generateInvite'])
            ->name('mairie.invitations.generate');
    });
});