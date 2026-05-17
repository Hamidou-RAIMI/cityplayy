<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pseudo' => ['required', 'string', 'max:50', 'unique:users,name'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'accept_cgu' => ['required', 'accepted'],
        ]);

        $twoFactorCode = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

        $user = User::create([
            'name' => $validated['pseudo'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'joueur',
            'password_changed' => false,
            'two_factor_code' => $twoFactorCode,
        ]);

        Log::info('2FA code generated for new user', ['user_id' => $user->id]);

        return response()->json([
            'success' => true,
            'message' => 'Inscription réussie. Veuillez confirmer votre code 2FA pour finaliser la connexion.',
            'user' => [
                'id' => $user->id,
                'pseudo' => $user->name,
                'email' => $user->email,
            ],
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pseudo' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('name', $validated['pseudo'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Identifiants invalides.',
            ], 401);
        }

        $twoFactorCode = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        $user->update(['two_factor_code' => $twoFactorCode]);

        Log::info('2FA code generated for login', ['user_id' => $user->id]);

        return response()->json([
            'success' => true,
            'message' => 'Connexion réussie. Veuillez saisir votre code 2FA pour finaliser.',
            'requires_2fa' => true,
        ]);
    }

    public function verify2FA(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pseudo' => ['required', 'string'],
            'code' => ['required', 'string', 'size:6'],
        ]);

        $user = User::where('name', $validated['pseudo'])->first();

        if (! $user || $user->two_factor_code !== $validated['code']) {
            return response()->json([
                'success' => false,
                'message' => 'Code 2FA invalide.',
            ], 401);
        }

        $user->update(['two_factor_code' => null]);

        $token = $user->createToken('mobile-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => '2FA vérifié avec succès.',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'pseudo' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }
}
