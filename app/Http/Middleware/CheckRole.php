<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string|null  $roles
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ?string $roles = null): Response
    {
        $user = $request->user();

        if (! $user) {
            return $this->forbidden($request);
        }

        $allowedRoles = array_filter(array_map('trim', explode(',', $roles ?? '')));

        if (! in_array($user->role, $allowedRoles, true)) {
            return $this->forbidden($request);
        }

        return $next($request);
    }

    protected function forbidden(Request $request): Response
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        return redirect()->back()->with('error', 'Accès refusé.')->setStatusCode(403);
    }
}
