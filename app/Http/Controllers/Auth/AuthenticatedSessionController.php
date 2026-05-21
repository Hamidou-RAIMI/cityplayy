<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Login', [
            'canResetPassword' => Route::has('password.request'),
            'status' => session('status'),
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        $user = \App\Models\User::where('email', $credentials['email'])->first();

        if (!$user || !\Hash::check($credentials['password'], $user->password)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        // Générer un nouveau code 2FA pour TOUS les utilisateurs
        $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $user->two_factor_code = $code;
        $user->two_factor_expires_at = now()->addMinutes(10);
        $user->save();

        // Envoyer le code par email
        $user->notify(new \App\Notifications\TwoFactorCode($code));

        // Stocker les informations dans la session pour la vérification 2FA
        $request->session()->put('2fa:user_id', $user->id);
        $request->session()->put('2fa:remember', $remember);

        return redirect()->route('two-factor.login');
    }

    /**
     * Show the two-factor challenge view.
     */
    public function showTwoFactorChallenge(Request $request): Response
    {
        // Vérifier si l'utilisateur a passé la première étape de connexion
        if (!$request->session()->has('2fa:user_id')) {
            return redirect()->route('login');
        }

        return Inertia::render('Auth/TwoFactorChallenge');
    }

    /**
     * Handle the two-factor challenge submission.
     */
    public function handleTwoFactorChallenge(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'size:6'],
        ]);

        $userId = $request->session()->get('2fa:user_id');
        $remember = $request->session()->get('2fa:remember', false);
        
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = \App\Models\User::find($userId);
        if (!$user) {
            return redirect()->route('login');
        }

        // Vérifier le code et l'expiration
        if ($user->two_factor_code !== $request->code || 
            now()->greaterThan($user->two_factor_expires_at)) {
            return back()->withErrors(['code' => 'Le code de vérification est invalide ou expiré.']);
        }

        // Effacer le code 2FA et la session temporaire
        $user->two_factor_code = null;
        $user->two_factor_expires_at = null;
        $user->save();

        $request->session()->forget('2fa:user_id');
        $request->session()->forget('2fa:remember');

        // Connecter l'utilisateur définitivement
        Auth::login($user, $remember);
        $request->session()->regenerate();

        $redirectRoute = match($user->role) {
            'super_admin' => 'admin.dashboard',
            'mairie' => 'mairie.dashboard',
            'joueur' => 'player.home',
            default => 'player.home',
        };

        return redirect()->intended(route($redirectRoute, absolute: false))
            ->with('success', "Connexion réussie ! Bienvenue {$user->name} !");
    }

    /**
     * Resend the two-factor authentication code.
     */
    public function resendTwoFactorCode(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('2fa:user_id');
        
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = \App\Models\User::find($userId);
        if (!$user) {
            return redirect()->route('login');
        }

        // Générer un nouveau code 2FA
        $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $user->two_factor_code = $code;
        $user->two_factor_expires_at = now()->addMinutes(10);
        $user->save();

        // Envoyer le code par email
        $user->notify(new \App\Notifications\TwoFactorCode($code));

        return back()->with('status', 'Un nouveau code de vérification a été envoyé !');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
