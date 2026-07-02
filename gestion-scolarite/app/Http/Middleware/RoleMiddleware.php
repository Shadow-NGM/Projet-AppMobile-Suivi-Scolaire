<?php
// fichier créé manuellement
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    // closure permet de passer à l'étape suivante
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Si l'utilisateur n'est pas connecté, on le redirige vers la page de connexion
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // 2. Si l'utilisateur est connecté mais n'a pas le bon rôle, on lui bloque l'accès (Erreur 403)
        if (Auth::user()->role !== $role) {
            abort(403, "Action non autorisée. Vous n'avez pas les droits nécessaires.");
        }

        return $next($request);
    }
}