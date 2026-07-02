<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EnseignantController extends Controller
{
    public function index()
    {
        $enseignants = User::where('role', 'enseignant')->orderBy('name')->get();
        return view('gestionnaire.enseignants.index', compact('enseignants'));
    }

    public function create()
    {
        return view('gestionnaire.enseignants.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'prenom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'telephone' => 'nullable|string|max:20',
        ]);

        User::create([
            'name' => $request->input('name'),
            'prenom' => $request->input('prenom'),
            'email' => $request->input('email'),
            'telephone' => $request->input('telephone'),
            'role' => 'enseignant',
            'password' => Hash::make('12345678'), // Mot de passe par défaut demandé par le sujet
        ]);

        return redirect()->route('enseignants.index')
            ->with('success', 'Enseignant créé avec succès. Mot de passe par défaut : 12345678');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('enseignants.index')->with('success', 'Enseignant supprimé.');
    }

    public function edit($id)
    {
        $enseignant = User::where('role', 'enseignant')->findOrFail($id);
        return view('gestionnaire.enseignants.edit', compact('enseignant'));
    }

    public function update(Request $request, $id)
    {
        $enseignant = User::where('role', 'enseignant')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:50',
            'prenom' => 'required|string|max:255',
            // L' id permet d'ignorer l'email actuel de l'enseignant lors de la vérification du unique
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'telephone' => 'nullable|string|max:20',
        ]);

        $enseignant->update([
            'name' => $request->input('name'),
            'prenom' => $request->input('prenom'),
            'email' => $request->input('email'),
            'telephone' => $request->input('telephone'),
        ]);

        return redirect()->route('enseignants.index')
            ->with('success', 'Le profil de l\'enseignant a été mis à jour avec succès.');
    }
}