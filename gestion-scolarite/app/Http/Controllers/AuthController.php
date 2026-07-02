<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // 1. Afficher le formulaire de connexion
    public function showLogin()
    {
        // Si l'utilisateur  est déjà connecté, on le redirige selon son rôle
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user()->role);
        }

        return view('auth.login');
    }

    // 2. Traiter la tentative de connexion
    public function login(Request $request)
    {
        // Validation des données saisies
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'L\'adresse email est obligatoire.',
            'email.email' => 'L\'adresse email doit être valide.',
            'password.required' => 'Le mot de passe est obligatoire.',
        ]);

        // Tentative de connexion
        if (Auth::attempt($credentials, $request->has('remember'))) {
            $request->session()->regenerate(); // Sécurité : régénérer la session

            // Redirection personnalisée selon le rôle
            return $this->redirectBasedOnRole(Auth::user()->role);
        }

        // Si la connexion échoue, on revient en arrière avec une erreur
        return back()->withErrors([
            'email' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
        ])->onlyInput('email');
    }

    // 3. Déconnexion de l'utilisateur
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // Fonction d'aide pour rediriger selon le rôle
    private function redirectBasedOnRole(string $role)
    {
        if ($role === 'gestionnaire') {
            return redirect()->route('gestionnaire.dashboard');
        }
        
        return redirect()->route('enseignant.dashboard');
    }
}