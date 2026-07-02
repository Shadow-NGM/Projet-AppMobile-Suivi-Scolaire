<?php

namespace App\Http\Controllers;

use App\Models\EcoleClasse;
use Illuminate\Http\Request;

class ClasseController extends Controller
{
    // on afficher la liste des classes
    public function index()
    {
        // On récupère toutes les classes de la base de données
        $classes = EcoleClasse::all();
        return view('gestionnaire.classes.index', compact('classes'));
    }

    // 2. Afficher le formulaire de création
    public function create()
    {
        return view('gestionnaire.classes.create');
    }

    // On enregistre la nouvelle classe en base de données
    public function store(Request $request)
    {
        // Validation stricte des données selon notre modélisation
        $request->validate([
            'nom' => 'required|string|max:50',
            'frais_scolarite' => 'required|numeric|min:0',
            'annee_scolaire' => 'required|string|max:20',
        ], [
            'nom.required' => 'Le nom de la classe est obligatoire (ex: CP1).',
            'frais_scolarite.required' => 'Le montant des frais est obligatoire.',
            'frais_scolarite.numeric' => 'Les frais doivent être un nombre.',
            'annee_scolaire.required' => 'L\'année scolaire est obligatoire (ex: 2025-2026).',
        ]);

        // Insertion en base de données via le modèle
        EcoleClasse::create([
            'nom' => $request->nom,
            'frais_scolarite' => $request->frais_scolarite,
            'annee_scolaire' => $request->annee_scolaire,
        ]);

        // Redirection vers la liste avec un message de succès
        return redirect()->route('classes.index')->with('success', 'La classe a été créée avec succès !');
    }
}