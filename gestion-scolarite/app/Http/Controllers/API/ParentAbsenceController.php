<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ParentAbsenceController extends Controller
{
    public function index($eleveId, Request $request)
    {
        $parent = $request->user();
        $anneeScolaire = "2025-2026";

        // Sécurité : On vérifie que cet élève est bien rattaché au parent connecté
        $eleve = $parent->enfants()->where('eleves.id', $eleveId)->first();

        if (!$eleve) {
            return response()->json(['status' => 'error', 'message' => 'Accès non autorisé.'], 403);
        }

        // les absences par année scolaire
        $absences = $eleve->absences()
            ->where('annee_scolaire', $anneeScolaire)  // ← AJOUT
            ->orderBy('date_absence', 'desc')
            ->get()
            ->map(fn($abs) => [
                'id' => $abs->id,
                'date_absence' => $abs->date_absence,
                'periode' => $abs->periode ?? 'journee',
                'motif' => $abs->motif ?? 'Aucun motif renseigné',
                'justifie' => (bool) $abs->justifie,
                'annee_scolaire' => $abs->annee_scolaire ?? $anneeScolaire,
            ]);

        return response()->json([
            'status' => 'success',
            'data' => $absences
        ]);
    }
}