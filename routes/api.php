<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EnvironmentController;
use App\Http\Controllers\Api\GameController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register'])->name('api.register');
Route::post('/verify-2fa', [AuthController::class, 'verify2FA'])->name('api.verify2fa');
Route::post('/login', [AuthController::class, 'login'])->name('api.login');

Route::middleware(['auth:sanctum', 'check.role:joueur'])->group(function () {
    Route::get('/villes', [EnvironmentController::class, 'index'])->name('api.environments.index');
    Route::post('/game/start', [EnvironmentController::class, 'initializeGame'])->name('api.game.start');
    Route::post('/game/verify', [GameController::class, 'checkPosition'])->name('api.game.verify');
    Route::post('/game/action', [GameController::class, 'handleFailureOption'])->name('api.game.action');
    Route::post('/game/end', [GameController::class, 'pauseOrTerminate'])->name('api.game.end');
    Route::get('/game/session/{id}/status', [GameController::class, 'getSessionStatus'])->name('api.game.status');

    Route::post('/team/create', [TeamController::class, 'store'])->name('api.team.create');
    Route::post('/team/join', [TeamController::class, 'joinByInviteToken'])->name('api.team.join');
    Route::post('/challenge/start', [TeamController::class, 'startChallenge'])->name('api.challenge.start');
});
