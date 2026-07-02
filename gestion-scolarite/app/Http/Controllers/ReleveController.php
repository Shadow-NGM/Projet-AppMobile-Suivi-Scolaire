<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use App\Models\Note;
use App\Models\EcoleClasse;
use Illuminate\Http\Request;

class ReleveController extends Controller
{
    public function index(Request $request)
    {
        $classes = EcoleClasse::orderBy('nom')->get();
        $eleves = collect();

        if ($request->has('ecole_classe_id')) {
            $eleves = Eleve::where('ecole_classe_id', $request->input('ecole_classe_id'))->orderBy('nom')->get();
        }

        return view('gestionnaire.releves.index', compact('classes', 'eleves'));
    }

    public function show(Request $request)
    {
        $request->validate([
            'eleve_id'       => 'required|exists:eleves,id',
            'trimestre'      => 'required|integer|in:1,2,3',
            'annee_scolaire' => 'required|string|max:9',
        ]);

        $eleveId = $request->input('eleve_id');
        $trimestre = $request->input('trimestre');
        $anneeScolaire = $request->input('annee_scolaire');

        $eleve = Eleve::with(['classe.classeMatieres.matiere'])->findOrFail($eleveId);
        $classeId = $eleve->ecole_classe_id;

        // Calcul du classement
        // On récupère tous les élèves de la classe
        $tousLesEleves = Eleve::where('ecole_classe_id', $classeId)->get();
        $moyennesClasse = [];

        foreach ($tousLesEleves as $camarade) {
            $notesCamarade = Note::where('eleve_id', $camarade->id)
                ->where('trimestre', $trimestre)
                ->where('annee_scolaire', $anneeScolaire)
                ->get();

            $totalPoints = 0;
            $totalCoefs = 0;

            foreach ($notesCamarade as $n) {
                $cm = $n->classeMatiere; 
                if ($cm) {
                    // Application stricte de ta formule : ramenée sur 10
                    $noteSur10 = ($n->note * 10) / $cm->bareme_max;
                    $totalPoints += ($noteSur10 * $cm->coefficient);
                    $totalCoefs += $cm->coefficient;
                }
            }
            
            $moyennesClasse[$camarade->id] = $totalCoefs > 0 ? ($totalPoints / $totalCoefs) : 0;
        }

        // On trie les moyennes du plus grand au plus petit pour établir le classement
        arsort($moyennesClasse);
        
        // On trouve la position de notre élève actuel
        $rang = 1;
        foreach ($moyennesClasse as $id => $moy) {
            if ($id == $eleveId) {
                break;
            }
            $rang++;
        }

        // On recupere les infos necessaires à l'affichage du bulletin
        $notes = Note::where('eleve_id', $eleveId)
            ->where('trimestre', $trimestre)
            ->where('annee_scolaire', $anneeScolaire)
            ->get()
            ->keyBy('classe_matiere_id');

        $lignesReleve = [];
        $totalPointsObtenus = 0;
        $totalCoefficients = 0;

        foreach ($eleve->classe->classeMatieres as $cm) {
            $noteSaisie = $notes->get($cm->id);
            $noteValeur = $noteSaisie ? $noteSaisie->note : null;
            $appreciation = $noteSaisie ? $noteSaisie->appreciation : '-';

            if ($noteValeur !== null) {
                // Ta formule : (Note x 10) / Barème max
                $noteSur10 = ($noteValeur * 10) / $cm->bareme_max;
                $totalPointsObtenus += ($noteSur10 * $cm->coefficient);
                $totalCoefficients += $cm->coefficient;
            }

            $lignesReleve[] = [
                'matiere'      => $cm->matiere->nom,
                'coefficient'  => $cm->coefficient,
                'bareme_max'   => $cm->bareme_max,
                'note'         => $noteValeur, // On garde la note d'origine pour l'affichage (ex: 16/20 ou 8/10)
                'appreciation' => $appreciation
            ];
        }

        $moyenneGenerale = $totalCoefficients > 0 ? round($totalPointsObtenus / $totalCoefficients, 2) : null;

        return view('gestionnaire.releves.show', compact('eleve', 'trimestre', 'anneeScolaire', 'lignesReleve', 'moyenneGenerale', 'rang'));
    }
}