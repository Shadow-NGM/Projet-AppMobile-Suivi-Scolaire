<?php
namespace App\Http\Controllers;

use App\Models\Affectation;
use App\Models\EcoleClasse;
use App\Models\User;
use Illuminate\Http\Request;

class AffectationController extends Controller
{
    public function index()
    {
        $affectations = Affectation::with(['enseignant', 'classe'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('gestionnaire.affectations.index', compact('affectations'));
    }

    public function create()
    {
        $enseignants = User::where('role', 'enseignant')->orderBy('name')->get();
        $classes     = EcoleClasse::orderBy('nom')->get();
        return view('gestionnaire.affectations.create', compact('enseignants', 'classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'enseignant_id'   => 'required|exists:users,id',
            'ecole_classe_id' => 'required|exists:ecole_classes,id',
            'annee_scolaire'  => 'required|string',
        ]);

        $enseignantId = $request->input('enseignant_id');
        $classeId     = $request->input('ecole_classe_id');
        $annee        = $request->input('annee_scolaire');
        $estTitulaire = $request->boolean('titulaire');

        // 1. Protection existante : Vérifier si cet enseignant est déjà affecté à cette classe
        $existe = Affectation::where('enseignant_id',   $enseignantId)
            ->where('ecole_classe_id', $classeId)
            ->where('annee_scolaire',  $annee)
            ->exists();

        if ($existe) {
            return back()->withInput()->with('error', 'Cet enseignant est déjà associé à cette classe pour cette année.');
        }

        // 2. Correction de la faille : Vérifier la règle de l'enseignant titulaire unique
        if ($estTitulaire) {
            $titulaireExiste = Affectation::where('ecole_classe_id', $classeId)
                ->where('annee_scolaire',  $annee)
                ->where('titulaire', true)
                ->with('enseignant') // On charge la relation pour récupérer son nom
                ->first();

            if ($titulaireExiste) {
                $nomEnseignant = $titulaireExiste->enseignant 
                    ? $titulaireExiste->enseignant->name . ' ' . $titulaireExiste->enseignant->prenom 
                    : 'un autre enseignant';

                return back()->withInput()->with(
                    'error', 
                    "Impossible de valider : M./Mme {$nomEnseignant} est déjà l'enseignant titulaire attitré de cette classe pour l'année {$annee}."
                );
            }
        }

        // 3. Si toutes les validations passent, on enregistre
        Affectation::create([
            'enseignant_id'   => $enseignantId,
            'ecole_classe_id' => $classeId,
            'annee_scolaire'  => $annee,
            'titulaire'       => $estTitulaire,
        ]);

        return redirect()->route('affectations.index')
            ->with('success', 'Affectation créée avec succès.');
    }

    public function destroy($id)
    {
        $affectation = Affectation::findOrFail($id);
        $affectation->delete();
        return redirect()->route('affectations.index')
            ->with('success', 'Affectation supprimée.');
    }
}