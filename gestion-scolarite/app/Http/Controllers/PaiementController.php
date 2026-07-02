<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Models\Eleve;
use App\Models\EcoleClasse;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PaiementController extends Controller
{
    // Liste de tous les paiements effectués
    public function index()
    {
        // On charge l'élève (et ses élèves archivés au cas où) ET sa classe de manière distincte
        $paiements = Paiement::with([
            'eleve' => function ($query) {
                $query->withTrashed();
            },
            'eleve.classe'
        ])
        ->orderBy('created_at', 'desc')
        ->get();

        return view('gestionnaire.paiements.index', compact('paiements'));
    }

    // Formulaire de saisie d'un nouveau paiement
    public function create(Request $request)
    {
        $classes = EcoleClasse::orderBy('nom')->get();
        $eleves = collect();

        // Si une classe est sélectionnée, on filtre les élèves pour faciliter la recherche
        if ($request->has('ecole_classe_id')) {
            $eleves = Eleve::where('ecole_classe_id', $request->input('ecole_classe_id'))
                ->orderBy('nom')
                ->get();
        }

        return view('gestionnaire.paiements.create', compact('classes', 'eleves'));
    }

    // Enregistrement du reçu de paiement
    public function store(Request $request)
    {
        // 1. Validation de base des types de données
        $request->validate([
            'eleve_id'       => 'required|exists:eleves,id',
            'montant'        => 'required|numeric|min:1',
            'annee_scolaire' => 'required|string|max:9',
        ]);

        // On récupére l'élève et les frais de scolarité fixés pour sa classe
        $eleve = Eleve::with('classe')->findOrFail($request->input('eleve_id'));
        $montantTotalScolarite = $eleve->classe->frais_scolarite; // Ex: 150000 FCFA

        // On calcule tout ce que cet élève a déjà versé jusqu'à présent
        $dejaPaye = Paiement::where('eleve_id', $eleve->id)->sum('montant');

        // Reste à payer
        $resteAPayer = $montantTotalScolarite - $dejaPaye;

        // Si le montant saisi est supérieur au reste à payer, on stoppe tout !
        if ($request->input('montant') > $resteAPayer) {
            return redirect()->back()
                ->withInput() // Permet de ne pas effacer les autres champs saisis
                ->withErrors([
                    'montant' => "Saisie refusée ! Le montant injecté dépasse le solde restant. Cet élève ne doit que " . number_format($resteAPayer, 0, ',', ' ') . " FCFA au maximum."
                ]);
        }

        // Si tout est bon, on procède à l'enregistrement du paiement
        Paiement::create([
            'eleve_id'       => $request->input('eleve_id'),
            'montant'        => $request->input('montant'),
            'annee_scolaire' => $request->input('annee_scolaire'),
            'reference' => 'REC-' . strtoupper(uniqid()),
        ]);

        return redirect()->route('paiements.index')
            ->with('success', 'Le paiement a été validé et enregistré. Le reçu est disponible.');
    }

    public function showRecu($id)
    {
        // 1. On charge le paiement avec l'élève (même s'il est archivé) et sa classe
        $paiement = Paiement::with([
            'eleve' => function ($query) {
                $query->withTrashed();
            },
            'eleve.classe'
        ])->findOrFail($id);

        $eleve = $paiement->eleve;

        // 2. Sécurisation : Si l'élève ou sa classe n'existe plus du tout (cas extrême)
        // On définit des valeurs par défaut pour éviter le crash du PDF
        $totalDu = 0;
        if ($eleve && $eleve->classe) {
            $totalDu = $eleve->classe->frais_scolarite;
        }

        // 3. Calcul du total payé par cet élève (historique complet)
        // Si l'élève existe, on somme ses paiements, sinon on prend juste le montant de ce reçu
        $totalPaye = $eleve 
            ? Paiement::where('eleve_id', $eleve->id)->sum('montant') 
            : $paiement->montant;

        // 4. Calcul du reste à payer
        $resteAPayer = max(0, $totalDu - $totalPaye);

        // 5. Génération du PDF avec les données sécurisées
        $pdf = Pdf::loadView('gestionnaire.paiements.recu', compact(
            'paiement', 
            'eleve',
            'totalDu', 
            'totalPaye', 
            'resteAPayer'
        ));

        return $pdf->stream('recu-' . $paiement->id . '.pdf');
    }
}