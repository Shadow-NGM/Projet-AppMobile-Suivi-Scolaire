<?php
namespace App\Http\Controllers;

use App\Models\Matiere;
use Illuminate\Http\Request;

class MatiereController extends Controller
{
    public function index()
    {
        $matieres = Matiere::all();
        return view('gestionnaire.matieres.index', compact('matieres'));
    }

    public function create()
    {
        return view('gestionnaire.matieres.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255|unique:matieres,nom',
        ]);

        Matiere::create(['nom' => $request->nom]);

        return redirect()->route('matieres.index')->with('success', 'Matiere ajoutée avec succès au catalogue.');
    }

    public function edit($id)
    {
        $matiere = Matiere::findOrFail($id);
        return view('gestionnaire.matieres.edit', compact('matiere'));
    }

    public function update(Request $request, $id)
    {
        $matiere = Matiere::findOrFail($id);

        $request->validate([
            'nom' => 'required|string|max:255|unique:matieres,nom,' . $id,
        ]);

        $matiere->update(['nom' => $request->nom]);

        return redirect()->route('matieres.index')->with('success', 'Matiere mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $idMatiere = Matiere::findOrFail($id);
        $idMatiere->delete();

        return redirect()->route('matieres.index')->with('success', 'Matiere retirée du catalogue.');
    }
}