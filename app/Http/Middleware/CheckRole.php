<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Vérifie que l'utilisateur connecté possède l'un des rôles autorisés.
     *
     * Usage dans les routes : ->middleware('role:admin,directeur')
     */
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('home');
        }

        if (!in_array(Auth::user()->role, $roles)) {
            abort(403, 'Accès non autorisé. Votre rôle ne permet pas cette action.');
        }

        return $next($request);
    }
}
