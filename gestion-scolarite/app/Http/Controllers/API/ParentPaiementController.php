<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Eleve;
use App\Models\Paiement;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ParentPaiementController extends Controller
{
    /**
     * Cette fonction renvoie le récapitulatif financier complet d'un élève (JSON pour l'application mobile).
     */
    public function index($eleveId, Request $request)
    {
        $parent = $request->user();
        $anneeScolaire = "2025-2026";

        // Sécurité : On vérifie que cet élève appartient bien au parent connecté
        $eleve = $parent->enfants()->with('classe')->where('eleves.id', $eleveId)->first();

        if (!$eleve) {
            return response()->json([
                'status' => 'error',
                'message' => 'Accès refusé ou élève non associé.'
            ], 403);
        }

        // Récupération des frais de la classe
        $totalScolarite = $eleve->classe ? $eleve->classe->frais_scolarite : 0;

        // Total déjà payé pour l'année scolaire en cours
        $totalPaye = Paiement::where('eleve_id', $eleve->id)
            ->where('annee_scolaire', $anneeScolaire)  // ← AJOUT
            ->sum('montant');

        // Calcul du reste à payer
        $resteAPayer = max(0, $totalScolarite - $totalPaye);

        // Historique des paiements pour l'année scolaire en cours
        $historique = Paiement::where('eleve_id', $eleve->id)
            ->where('annee_scolaire', $anneeScolaire)  // ← AJOUT
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(fn($p) => [
                'id' => $p->id,
                'montant' => $p->montant,
                'reference' => $p->reference,
                'date_paiement' => $p->created_at->format('d/m/Y'),
            ]);

        return response()->json([
            'status' => 'success',
            'data' => [
                'frais_scolarite_total' => $totalScolarite,
                'total_paye' => $totalPaye,
                'reste_a_payer' => $resteAPayer,
                'historique_versements' => $historique
            ]
        ], 200);
    }

    /**
     * Téléchargement du reçu de paiement au format PDF (Flux binaire).
     */
    public function downloadRecu($paiementId, Request $request)
    {
        $parent = $request->user();
        
        // On vérifie que le paiement appartient bien à un enfant lié à ce parent
        $estAutorise = $parent->enfants()
            ->whereHas('paiements', function($query) use ($paiementId) {
                $query->where('id', $paiementId);
            })->exists();

        if (!$estAutorise) {
            return response()->json(['status' => 'error', 'message' => 'Accès refusé.'], 403);
        }

        $paiement = Paiement::with('eleve.classe')->findOrFail($paiementId);

        $eleve = $paiement->eleve;
        $totalScolarite = $eleve->classe ? $eleve->classe->frais_scolarite : 0;
        
        $totalPaye = Paiement::where('eleve_id', $eleve->id)->sum('montant');
        
        $resteAPayer = max(0, $totalScolarite - $totalPaye);
        
        $totalDu = $totalScolarite;

        $pdf = Pdf::loadView('gestionnaire.paiements.recu', [
            'paiement' => $paiement,
            'totalDu' => $totalDu,        // ← AJOUTÉ
            'totalPaye' => $totalPaye,    // ← AJOUTÉ
            'resteAPayer' => $resteAPayer, // ← AJOUTÉ
        ]);
        
        return $pdf->download('recu-paiement-'.$paiement->id.'.pdf');
    }
}