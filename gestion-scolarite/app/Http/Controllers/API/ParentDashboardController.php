<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\MoyenneService;
use Illuminate\Http\Request;

class ParentDashboardController extends Controller
{
    public function __construct(
        private MoyenneService $moyenneService
    ) {}

    public function mesEnfants(Request $request)
    {
        $parent = $request->user();
        $anneeScolaire = "2025-2026";

        $enfants = $parent->enfants()
            ->with(['classe' => function($query) use ($anneeScolaire) {
                $query->where('annee_scolaire', $anneeScolaire);
            }])
            ->get();

        $enfantsAvecPhoto = $enfants->filter(function ($eleve) {
            return $eleve->classe !== null;
        })->map(function ($eleve) {
            return [
                'id' => $eleve->id,
                'nom' => $eleve->nom,
                'prenom' => $eleve->prenom,
                'classe' => $eleve->classe,
                'statut_scolaire' => $eleve->statut_scolaire ?? 'Actif',
                'photo_url' => $eleve->photo ? asset('storage/' . $eleve->photo) : null,
                'lien' => $eleve->pivot->lien ?? null,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $enfantsAvecPhoto
        ]);
    }

    /**
     *  RÉSUMÉ DE L'ENFANT AVEC PRISE EN COMPTE DU TRIMESTRE
     */
    public function resumeEnfant($id, Request $request)
    {
        $parent = $request->user();
        $anneeScolaire = "2025-2026";
        
        $trimestre = $request->input('trimestre', 1);
        

        $eleve = $parent->enfants()
            ->with('classe')
            ->where('eleves.id', $id)
            ->first();

        if (!$eleve) {
            return response()->json(['status' => 'error', 'message' => 'Élève non associé.'], 404);
        }

        $moyenneAnnuelle = $this->moyenneService->moyenneAnnuelle($eleve, $anneeScolaire);
        // Moyenne + rang par trimestre
        $moyenneGenerale = $this->moyenneService->moyenneParTrimestre($eleve, $anneeScolaire, $trimestre);
        $rang = $this->moyenneService->calculerRangParTrimestre($eleve, $anneeScolaire, $trimestre);

        $dernieresNotes = $eleve->notes()
            ->with('classeMatiere.matiere')
            ->where('annee_scolaire', $anneeScolaire)
            ->where('trimestre', $trimestre)
            ->orderBy('created_at', 'desc')
            ->take(3)->get()->map(fn($note) => [
                'matiere' => $note->classeMatiere->matiere->nom ?? 'N/A',
                'note' => $note->note,
                'bareme_max' => $note->classeMatiere->bareme_max ?? 10,
                'trimestre' => $note->trimestre,
            ]);

        $totalAbsences = $eleve->absences()
            ->where('annee_scolaire', $anneeScolaire)
            ->count();

        return response()->json([
            'status' => 'success',
            'data' => [
                'eleve' => [
                    'id' => $eleve->id,
                    'nom' => $eleve->nom,
                    'prenom' => $eleve->prenom,
                    'classe' => $eleve->classe->nom ?? 'N/A',
                    'photo_url' => $eleve->photo ? asset('storage/' . $eleve->photo) : null,
                    'lien' => $eleve->pivot->lien ?? null,
                ],
                'statistiques' => [
                    'moyenne_annuelle' => $moyenneAnnuelle,
                    'moyenne_generale' => $moyenneGenerale,  // Moyenne du trimestre
                    'rang' => $rang,                        // Rang du trimestre
                    'total_absences' => $totalAbsences,
                ],
                'dernieres_notes' => $dernieresNotes,       // Notes du trimestre
                'photo_url' => $eleve->photo ? asset('storage/' . $eleve->photo) : null,
            ]
        ]);
    }

    /**
     * Profil du parent
     */
    public function profil(Request $request)
    {
        $parent = $request->user();

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $parent->id,
                'nom' => $parent->name,
                'prenom' => $parent->prenom,
                'email' => $parent->email,
                'telephone' => $parent->telephone,
            ]
        ]);
    }
}