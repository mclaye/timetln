<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role
     * @return mixed
     */
    public function handle(Request $request, Closure $next, string $role)
    {
        // Vérifier si l'utilisateur est authentifié
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Vérifier si l'utilisateur a le bon rôle
        $user = Auth::user();

        // Si l'utilisateur n'a pas le rôle requis
        if ($user->role !== $role) {
            // Vous pouvez rediriger vers une page d'erreur
            abort(403, 'Accès non autorisé.');
        }

        return $next($request);
    }
}
