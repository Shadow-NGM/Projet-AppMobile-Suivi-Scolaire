<?php
namespace App\Http\Controllers;

use App\Models\ClasseMatiere;
use App\Models\EcoleClasse;
use App\Models\Matiere;
use Illuminate\Http\Request;

class ClasseMatiereController extends Controller
{
    public function index()
    {
        $classeMatieres = ClasseMatiere::with(['classe', 'matiere'])
            ->orderBy('ecole_classe_id')
            ->get();
        return view('gestionnaire.classe_matieres.index', compact('classeMatieres'));
    }

    public function create()
    {
        $classes  = EcoleClasse::orderBy('nom')->get();
        $matieres = Matiere::orderBy('nom')->get();
        return view('gestionnaire.classe_matieres.create', compact('classes', 'matieres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ecole_classe_id' => 'required|exists:ecole_classes,id',
            'annee_scolaire'  => 'required|string',
            'matieres'        => 'required|array|min:1',
        ]);

        $classeId    = $request->input('ecole_classe_id');
        $annee       = $request->input('annee_scolaire');
        $nbInseres   = 0;

        foreach ($request->input('matieres') as $mat) {
            // On ne traite que les lignes cochées
            if (empty($mat['actif']) || empty($mat['matiere_id'])) {
                continue;
            }

            $existe = ClasseMatiere::where('ecole_classe_id', $classeId)
                ->where('matiere_id',     $mat['matiere_id'])
                ->where('annee_scolaire', $annee)
                ->exists();

            if (!$existe) {
                ClasseMatiere::create([
                    'ecole_classe_id' => $classeId,
                    'matiere_id'      => $mat['matiere_id'],
                    'coefficient'     => $mat['coefficient'] ?? 1,
                    'bareme_max'      => $mat['bareme_max'] ?? 10,
                    'annee_scolaire'  => $annee,
                ]);
                $nbInseres++;
            }
        }

        if ($nbInseres === 0) {
            return back()->with('error', 'Aucune matière cochée ou tout existe déjà.');
        }

        return redirect()->route('classe_matieres.index')
            ->with('success', "$nbInseres matière(s) configurée(s) avec succès.");
    }

    public function destroy($id)
    {
        $cm = ClasseMatiere::findOrFail($id);
        $cm->delete();
        return redirect()->route('classe_matieres.index')
            ->with('success', 'Matière retirée de la classe.');
    }
}