<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PasswordChanged
{
    public function handle(Request $request, Closure $next): Response
    {
        // Si le parent est connecté mais qu'il n'a pas encore changé son mot de passe
        if ($request->user() && !$request->user()->password_changed) {
            return response()->json([
                'status' => 'error',
                'message' => 'Changement de mot de passe obligatoire lors de la première connexion.',
                'code' => 'PASSWORD_NOT_CHANGED'
            ], 403);
        }

        return $next($request);
    }
}