<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Affectation;
use App\Models\ClasseMatiere;
use App\Models\Eleve;
use App\Models\EcoleClasse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    // Écran principal de l'enseignant : liste de ses classes affectées
    public function index(Request $request) // request permet de capter le selecteur d'année
    {
        $enseignantId = Auth::id();

        // Calcul automatique par défaut de l'année scolaire en cours
        $moisActuel = (int)date('n');
        $anneeActuelle = (int)date('Y');
        
        $anneeScolaireDynamique = $moisActuel >= 8 
            ? $anneeActuelle . '-' . ($anneeActuelle + 1)
            : ($anneeActuelle - 1) . '-' . $anneeActuelle;

        // Si l'enseignant a choisi une année spécifique dans le sélecteur, on prend celle-là !
        if ($request->has('annee_scolaire')) {
            $anneeScolaireDynamique = $request->input('annee_scolaire');
        }

        // Récupération des affectations filtrées
        $affectations = Affectation::with('classe.eleves')
            ->where('enseignant_id', $enseignantId)
            ->where('annee_scolaire', $anneeScolaireDynamique)
            ->get();

        // Liste de toutes ses années d'exercice pour alimenter le select de la vue
        $anneesDisponibles = Affectation::where('enseignant_id', $enseignantId)
            ->distinct()
            ->pluck('annee_scolaire')
            ->values();

        return view('enseignant.notes.index', compact('affectations', 'anneeScolaireDynamique', 'anneesDisponibles'));
    }
    // On Charge le livret complet de toutes les matières pour un élève précis
    public function create(Request $request)
    {
        $request->validate([
            'eleve_id' => 'required|exists:eleves,id',
        ]);

        $eleveId = $request->input('eleve_id');
        $eleve = Eleve::with('classe')->findOrFail($eleveId);
        $classeId = $eleve->ecole_classe_id;
        
        //On récupère l'année via la classe
        $annee = $eleve->classe->annee_scolaire ?? '2025-2026';
        
        $trimestre = $request->input('trimestre', 1);

        $programmeMatieres = ClasseMatiere::with('matiere')
            ->where('ecole_classe_id', $classeId)
            ->where('annee_scolaire', $annee)  // On utilise l'année de la classe
            ->get();

        $notesExistantes = Note::where('eleve_id', $eleveId)
            ->where('trimestre', $trimestre)
            ->where('annee_scolaire', $annee)
            ->get()
            ->keyBy('classe_matiere_id');

        return view('enseignant.notes.create', compact('eleve', 'programmeMatieres', 'notesExistantes', 'trimestre', 'annee'));
    }

    // Enregistrement des notes récoltées pour l'élève
    public function store(Request $request)
    {
        $request->validate([
            'eleve_id'       => 'required|exists:eleves,id',
            'trimestre'      => 'required|integer|in:1,2,3',
            'annee_scolaire' => 'required|string',
            'notes'          => 'required|array',
            'notes.*.classe_matiere_id' => 'required|exists:classe_matieres,id',
            'notes.*.note'              => 'nullable|numeric|min:0',
            'notes.*.appreciation'      => 'nullable|string|max:150',
        ]);

        $enseignantId = Auth::id();
        $eleveId = $request->input('eleve_id');
        $trimestre = $request->input('trimestre');
        $anneeScolaire = $request->input('annee_scolaire');

        foreach ($request->input('notes') as $saisie) {
            
            // Si la ligne de note est laissée vide ou vidée, on n'enregistre rien
            if ($saisie['note'] === null || $saisie['note'] === '') {
                continue;
            }

            // On récupère la configuration pour valider dynamiquement avec le bareme_max de la matière
            $configMatiere = ClasseMatiere::findOrFail($saisie['classe_matiere_id']);

            if ($saisie['note'] > $configMatiere->bareme_max) {
                return back()->with('error', "Attention, la note saisie en {$configMatiere->matiere->nom} dépasse le barème maximal autorisé (Max : {$configMatiere->bareme_max}).");
            }

            // Grâce à updateOrCreate, si la note existe déjà pour cet élève/matière/période, elle est modifiée (UPDATE)
            Note::updateOrCreate(
                [
                    'eleve_id'          => $eleveId,
                    'classe_matiere_id' => $saisie['classe_matiere_id'],
                    'trimestre'         => $trimestre,
                    'annee_scolaire'    => $anneeScolaire,
                ],
                [
                    'enseignant_id' => $enseignantId,
                    'note'          => $saisie['note'],
                    'appreciation'  => $saisie['appreciation'] ?? null,
                ]
            );
        }

        return redirect()->route('notes.index')
            ->with('success', "Le livret de notes de l'élève a bien été mis à jour.");
    }

    public function classement(Request $request)
    {
        $request->validate([
            'ecole_classe_id' => 'required|exists:ecole_classes,id',
            'trimestre'       => 'required|integer|in:1,2,3',
            'annee_scolaire'  => 'required|string',
        ]);

        $classeId      = $request->input('ecole_classe_id');
        $trimestre     = $request->input('trimestre');
        $anneeScolaire = $request->input('annee_scolaire');

        $eleves = Eleve::where('ecole_classe_id', $classeId)
            ->orderBy('nom')
            ->get();

        $classement = [];

        foreach ($eleves as $eleve) {
            $notes = Note::where('eleve_id', $eleve->id)
                ->where('trimestre', $trimestre)
                ->where('annee_scolaire', $anneeScolaire)
                ->with('classeMatiere')
                ->get();

            $totalPoints = 0;
            $totalCoefs  = 0;

            foreach ($notes as $note) {
                $cm = $note->classeMatiere;
                if ($cm) {
                    $noteSur10    = ($note->note * 10) / $cm->bareme_max;
                    $totalPoints += $noteSur10 * $cm->coefficient;
                    $totalCoefs  += $cm->coefficient;
                }
            }

            $moyenne = $totalCoefs > 0
                ? round($totalPoints / $totalCoefs, 2)
                : null;

            $classement[] = [
                'eleve'   => $eleve,
                'moyenne' => $moyenne,
            ];
        }

        // Trie par moyenne décroissante avec la fonction usort, null en dernier
        usort($classement, function ($a, $b) {
            if ($a['moyenne'] === null) return 1;
            if ($b['moyenne'] === null) return -1;
            return $b['moyenne'] <=> $a['moyenne'];
        });

        // Ajout du rang
        foreach ($classement as $index => &$item) {
            $item['rang'] = $index + 1;
        }

        $classe =EcoleClasse::find($classeId);

        if (Auth::user()->role === 'gestionnaire') {
        return view('gestionnaire.notes.classement', compact('classement', 'classe', 'trimestre', 'anneeScolaire'));
        }
        return view('enseignant.notes.classement', compact('classement', 'classe', 'trimestre', 'anneeScolaire'));
    }

    // fonction indexe destinée au gestionnaire uniquement
    public function indexGestionnaire(Request $request, $ecole_classe_id)
    {
        $classe = EcoleClasse::findOrFail($ecole_classe_id);
        $trimestre = $request->input('trimestre', 1);
        
        // Calcul de l'année en cours (identique à ton dashboard)
        $moisActuel = (int)date('n');
        $anneeActuelle = (int)date('Y');
        $anneeScolaire = $moisActuel >= 8 
            ? $anneeActuelle . '-' . ($anneeActuelle + 1)
            : ($anneeActuelle - 1) . '-' . $anneeActuelle;

        // On récupère les élèves de la classe avec leurs notes pour ce trimestre et cette année
        $eleves = Eleve::where('ecole_classe_id', $ecole_classe_id)->get();
        
        // On récupère le programme des matières de cette classe
        $programmeMatieres = ClasseMatiere::with('matiere')
            ->where('ecole_classe_id', $ecole_classe_id)
            ->where('annee_scolaire', $anneeScolaire)
            ->get();

        // On récupère toutes les notes de la classe pour les lister proprement
        $notes = Note::where('trimestre', $trimestre)
            ->where('annee_scolaire', $anneeScolaire)
            ->get()
            ->groupBy('eleve_id');

        return view('gestionnaire.notes.index', compact('classe', 'eleves', 'programmeMatieres', 'notes', 'trimestre', 'anneeScolaire'));
    }

    // Pour le gestionnaire (copie de classement)
    public function classementGestionnaire($ecole_classe_id, Request $request)
    {
        $trimestre = $request->input('trimestre', 1);
        $anneeScolaire = $request->input('annee_scolaire', '2025-2026');

        $eleves = Eleve::where('ecole_classe_id', $ecole_classe_id)
            ->orderBy('nom')
            ->get();

        $classement = [];

        foreach ($eleves as $eleve) {
            $notes = Note::where('eleve_id', $eleve->id)
                ->where('trimestre', $trimestre)
                ->where('annee_scolaire', $anneeScolaire)
                ->with('classeMatiere')
                ->get();

            $totalPoints = 0;
            $totalCoefs = 0;

            foreach ($notes as $note) {
                $cm = $note->classeMatiere;
                if ($cm) {
                    $noteSur10 = ($note->note * 10) / $cm->bareme_max;
                    $totalPoints += $noteSur10 * $cm->coefficient;
                    $totalCoefs += $cm->coefficient;
                }
            }

            $moyenne = $totalCoefs > 0 ? round($totalPoints / $totalCoefs, 2) : null;

            $classement[] = [
                'eleve' => $eleve,
                'moyenne' => $moyenne,
            ];
        }

        usort($classement, function ($a, $b) {
            if ($a['moyenne'] === null) return 1;
            if ($b['moyenne'] === null) return -1;
            return $b['moyenne'] <=> $a['moyenne'];
        });

        foreach ($classement as $index => &$item) {
            $item['rang'] = $index + 1;
        }

        $classe = EcoleClasse::find($ecole_classe_id);

        return view('gestionnaire.notes.classement', compact('classement', 'classe', 'trimestre', 'anneeScolaire'));
    }
}