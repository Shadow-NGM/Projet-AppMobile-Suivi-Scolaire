<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\Eleve;
use App\Models\EcoleClasse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsenceController extends Controller
{
    /**
     * 1. INDEX (Espace Gestionnaire)
     * Liste globale de toutes les absences de l'école pour le suivi.
     */
    public function index()
    {
        // On récupère les absences triées par date récente avec les infos de l'élève
        $absences = Absence::with('eleve.classe')->orderBy('date_absence', 'desc')->paginate(15);
        
        return view('enseignant.absences.index', compact('absences'));
    }

    /**
     * 2. CREATE (Espace Enseignant)
     * Interface pour que l'enseignant charge SES classes affectées et coche les absents.
     */
    public function create(Request $request)
    {
        $enseignant = Auth::user(); // L'enseignant connecté

        // On récupère uniquement les classes affectées à cet enseignant
        $classes = $enseignant->affectations()->with('classe')->get()->map(function($affectation) {
            return $affectation->classe;
        })->filter()->unique('id');

        $classeSelectionnee = null;
        $eleves = collect();

        if ($request->has('ecole_classe_id')) {
            $idClasse = $request->ecole_classe_id;

            // On verifie si l'enseignant est bien affecté à cette classe
            $aAcces = $enseignant->affectations()->where('ecole_classe_id', $idClasse)->exists();

            if (!$aAcces) {
                return redirect()->route('absences.create')->with('error', 'Action non autorisée. Vous n\'êtes pas affecté à cette classe.');
            }

            // Si c'est bon, on charge la classe et ses élèves actifs uniquement
            $classeSelectionnee = EcoleClasse::findOrFail($idClasse);
            $eleves = Eleve::where('ecole_classe_id', $idClasse)
                ->where('statut_scolaire', 'actif')
                ->orderBy('nom')
                ->get();
        }

        return view('enseignant.absences.create', compact('classes', 'classeSelectionnee', 'eleves'));
    }

    /**
     * ENREGISTREMENT DE L'APPEL (Espace Enseignant)
     */
    public function store(Request $request)
    {
        $enseignant = Auth::user();

        // Vérification lors de la soumission des données
        $aAcces = $enseignant->affectations()->where('ecole_classe_id', $request->ecole_classe_id)->exists();
        if (!$aAcces) {
            return redirect()->route('absences.create')->with('error', 'Action non autorisée.');
        }

        // Validation incluant la période ('matin' ou 'apres_midi')
        $request->validate([
            'ecole_classe_id' => 'required|exists:ecole_classes,id',
            'date_absence'    => 'required|date|before_or_equal:today',
            'periode'         => 'required|in:matin,apres_midi',
            'absents'         => 'nullable|array', // Peut être vide si 100% de présence
        ]);

        $date = $request->input('date_absence');
        $periode = $request->input('periode');
        $absents = $request->input('absents', []);

        
        // 2. Enregistrement des élèves cochés absents
        foreach ($absents as $eleveId) {
            Absence::create([
                'eleve_id'     => $eleveId,
                'date_absence' => $date,
                'periode'      => $periode,
                'motif'        => 'Non spécifié',
                'justifie'     => false
            ]);
        }

        // Redirection vers le formulaire d'appel avec un message de succès
        return redirect()->route('absences.create', [
            'ecole_classe_id' => $request->ecole_classe_id,
            'date_absence'    => $date,
            'periode'         => $periode
        ])->with('success', 'Feuille d\'appel enregistrée avec succès !');
    }

    /**
     * 3. SHOW (Espace Gestionnaire)
     */
    public function show($id)
    {
        $absence = Absence::with('eleve.classe')->findOrFail($id);
        
        return view('enseignant.absences.show', compact('absence'));
    }

    /**
     * MISE À JOUR DE L'ABSENCE (Espace Gestionnaire)
     */
    public function update(Request $request, $id)
    {
        $absence = Absence::findOrFail($id);

        $request->validate([
            'motif'    => 'required|string|max:255',
            'justifie' => 'required|boolean',
        ]);

        $absence->update([
            'motif'    => $request->input('motif'),
            'justifie' => $request->input('justifie'),
        ]);

        return redirect()->route('absences.index')->with('success', 'L\'absence a été mise à jour et justifiée.');
    }
}