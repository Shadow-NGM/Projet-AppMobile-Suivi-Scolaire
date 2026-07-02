<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use App\Models\EcoleClasse;
use App\Models\Paiement;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $annee = '2025-2026';
        
        // Les stats financiers (Collectés vs Attendus)
        $classes = EcoleClasse::withCount('eleves')->get();
        
        $fraisAttendus = 0;
        foreach ($classes as $classe) {
            // Frais attendus = montant fixé pour la classe x nombre d'élèves inscrits
            $fraisAttendus += ($classe->frais_scolarite * $classe->eleves_count);
        }

        // Frais collectés = somme de tous les versements de l'année
        $fraisCollectes = Paiement::where('annee_scolaire', $annee)->sum('montant');
        $resteAPayerGlobal = $fraisAttendus - $fraisCollectes;

        // Liste des impayés(eleves)
        $eleves = Eleve::with('classe')->get();
        $elevesEnRetard = [];

        foreach ($eleves as $eleve) {
            $totalVerse = Paiement::where('eleve_id', $eleve->id)
                ->where('annee_scolaire', $annee)
                ->sum('montant');

            $fraisClasse = $eleve->classe->frais_scolarite ?? 0;
            $reste = $fraisClasse - $totalVerse;

            // Si l'élève n'a pas tout payé, on l'ajoute à la liste des impayés
            if ($reste > 0) {
                $elevesEnRetard[] = [
                    'nom' => $eleve->nom,
                    'prenom' => $eleve->prenom,
                    'classe' => $eleve->classe->nom,
                    'frais_total' => $fraisClasse,
                    'total_verse' => $totalVerse,
                    'reste_a_payer' => $reste
                ];
            }
        }

        return view('gestionnaire.dashboard', compact('fraisAttendus', 'fraisCollectes', 'resteAPayerGlobal', 'elevesEnRetard'));
    }
}