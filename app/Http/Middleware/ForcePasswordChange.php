<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForcePasswordChange
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // On vérifie si c'est une mairie qui n'a pas encore changé son pass
        if ($user && $user->role === 'mairie' && !$user->password_changed) {
            $routeName = $request->route()?->getName();

            // 💡 AUTORISATIONS : On ne redirige PAS si on est déjà sur les routes cruciales
            $allowedRoutes = [
                'mairie.password.change', // Affichage du formulaire
                'mairie.password.update', // Soumission du formulaire (POST)
                'logout'                  // Permettre de se déconnecter
            ];

            if (!in_array($routeName, $allowedRoutes)) {
                // Pour Inertia, un redirect()->route() classique fonctionne s'il est fluide,
                // mais on s'assure qu'il pointe vers une méthode de contrôleur qui utilise Inertia::render
                return redirect()->guest(route('mairie.password.change'));
            }
        }

        return $next($request);
    }
}