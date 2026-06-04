<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::guard($guard)->user();

                $redirectRoute = match($user->role) {
                    'super_admin' => 'admin.dashboard',
                    'mairie' => 'mairie.dashboard',
                    'joueur' => 'player.home',
                    default => 'player.home',
                };

                return redirect()->route($redirectRoute);
            }
        }

        return $next($request);
    }
}
