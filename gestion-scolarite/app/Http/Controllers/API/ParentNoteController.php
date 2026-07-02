<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\MoyenneService;
use Illuminate\Http\Request;

class ParentNoteController extends Controller
{
    // Injection du service de calcul
    public function __construct(
        private MoyenneService $moyenneService
    ) {}

    public function index($eleveId, Request $request)
    {
        $parent = $request->user();
        $anneeScolaire = "2025-2026"; // 

        // On vérifier que l'élève appartient au parent
        $eleve = $parent->enfants()->where('eleves.id', $eleveId)->first();

        if (!$eleve) {
            return response()->json(['status' => 'error', 'message' => 'Accès refusé.'], 403);
        }

        // On récupére toutes les notes
        $notes = $eleve->notes()
            ->with('classeMatiere.matiere')
            ->where('annee_scolaire', $anneeScolaire)
            ->get();

        // Groupement par trimestre avec calcul de la moyenne pondérée pour chaque groupe
        $donneesGroupes = $notes->groupBy('trimestre')->map(function ($notesDuTrimestre) {
            return [
                'moyenne_trimestre' => $this->moyenneService->calculerMoyennePonderee($notesDuTrimestre),
                'details' => $notesDuTrimestre->map(fn($n) => [
                    'id' => $n->id,
                    'matiere' => $n->classeMatiere->matiere->nom ?? 'N/A',
                    'note' => $n->note,
                    'bareme_max' => $n->classeMatiere->bareme_max ?? 10,
                    'coefficient' => $n->classeMatiere->coefficient ?? 1,
                ]),
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $donneesGroupes
        ]);
    }
}