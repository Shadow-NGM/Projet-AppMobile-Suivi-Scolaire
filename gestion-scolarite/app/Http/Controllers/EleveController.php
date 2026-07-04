<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Eleve;
use App\Models\EcoleClasse;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EleveController extends Controller
{
    public function index()
    {
        $eleves = Eleve::with('classe')->orderBy('nom')->paginate(15);
        return view('gestionnaire.eleves.index', compact('eleves'));
    }

    public function create()
    {
        $classes = EcoleClasse::orderBy('nom')->get();
        $parents = User::where('role', 'parent')->orderBy('name')->get();
        return view('gestionnaire.eleves.create', compact('classes', 'parents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'             => 'required|string|max:100',
            'prenom'          => 'required|string|max:100',
            'date_naissance'  => 'required|date|before:today',
            'sexe'            => 'required|in:M,F',
            'photo'           => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'adresse'         => 'nullable|string|max:255',
            'ecole_classe_id' => 'required|exists:ecole_classes,id',
            
            'parent_option'   => 'required|in:existant,nouveau',
            
            // Si parent existant
            'parent_id'       => 'required_if:parent_option,existant|nullable|exists:users,id',
            
            // Si nouveau parent
            'parent_nom'      => 'required_if:parent_option,nouveau|nullable|string|max:100',
            'parent_prenom'   => 'required_if:parent_option,nouveau|nullable|string|max:100',
            'parent_email'    => 'required_if:parent_option,nouveau|nullable|email|unique:users,email',
            'parent_contact'  => 'required_if:parent_option,nouveau|nullable|string|max:20',
            'parent_lien'     => 'required|in:pere,mere,tuteur',
        ], [
            'nom.required'            => 'Le nom de l\'élève est obligatoire.',
            'prenom.required'         => 'Le prénom de l\'élève est obligatoire.',
            'date_naissance.required' => 'La date de naissance est obligatoire.',
            'parent_email.unique'     => 'Cet email est déjà utilisé par un autre compte parent.',
            'parent_id.required_if'   => 'Veuillez sélectionner un parent existant.',
            'parent_nom.required_if'  => 'Le nom du nouveau parent est obligatoire.',
        ]);

        // Utilisation d'une transaction pour s'assurer que tout passe ou tout échoue
        DB::transaction(function () use ($request) {
            
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('photos', 'public');
            }

            $parentId = null;

            if ($request->input('parent_option') === 'existant') {
                $parentId = $request->input('parent_id');
            } else {
                // Création du nouveau compte utilisateur pour le parent
                $nouveauParent = User::create([
                    'name' => strtoupper($request->input('parent_nom')),
                    'prenom' => $request->input('parent_prenom'),
                    'email' => $request->input('parent_email'),
                    'telephone' => $request->input('parent_contact'),
                    'password' => Hash::make('password'), // Mot de passe provisoire par défaut
                    'role' => 'parent',
                    'password_changed' => false,
                ]);
                $parentId = $nouveauParent->id;
            }

            $eleve = Eleve::create([
                'nom'             => $request->input('nom'),
                'prenom'          => $request->input('prenom'),
                'date_naissance'  => $request->input('date_naissance'),
                'sexe'            => $request->input('sexe'),
                'photo'           => $photoPath,
                'adresse'         => $request->input('adresse'),
                'ecole_classe_id' => $request->input('ecole_classe_id'),
                'statut_scolaire' => 'actif',
                'redouble'        => false,
            ]);

            // Création de la liaison dans la table pivot (parent_eleves)
            DB::table('parent_eleves')->insert([
                'parent_id'  => $parentId,
                'eleve_id'   => $eleve->id,
                'lien'       => $request->input('parent_lien'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('eleves.index')
            ->with('success', 'Élève inscrit et compte parent associé avec succès.');
    }

    public function show($id)
    {
        $eleve = Eleve::with(['classe', 'notes.classeMatiere.matiere', 'paiements'])->findOrFail($id);
        return view('gestionnaire.eleves.show', compact('eleve'));
    }

    public function edit($id)
    {
        $eleve   = Eleve::findOrFail($id);
        $classes = EcoleClasse::orderBy('nom')->get();
        return view('gestionnaire.eleves.edit', compact('eleve', 'classes'));
    }

    public function update(Request $request, $id)
    {
        $eleve = Eleve::findOrFail($id);

        $request->validate([
            'nom'             => 'required|string|max:100',
            'prenom'          => 'required|string|max:100',
            'date_naissance'  => 'required|date|before:today',
            'sexe'            => 'required|in:M,F',
            'photo'           => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'adresse'         => 'nullable|string|max:255',
            'ecole_classe_id' => 'required|exists:ecole_classes,id',
            'statut_scolaire' => 'required|in:actif,exclu,transfere',
        ]);

        $photoPath = $eleve->photo;
        if ($request->hasFile('photo')) {
            if ($eleve->photo) {
                Storage::disk('public')->delete($eleve->photo);
            }
            $photoPath = $request->file('photo')->store('photos', 'public');
        }

        $eleve->update([
            'nom'             => $request->input('nom'),
            'prenom'          => $request->input('prenom'),
            'date_naissance'  => $request->input('date_naissance'),
            'sexe'            => $request->input('sexe'),
            'photo'           => $photoPath,
            'adresse'         => $request->input('adresse'),
            'ecole_classe_id' => $request->input('ecole_classe_id'),
            'statut_scolaire' => $request->input('statut_scolaire'),
            'redouble'        => $request->boolean('redouble'),
        ]);

        return redirect()->route('eleves.index')
            ->with('success', 'Élève mis à jour.');
    }

    public function destroy($id)
    {
        $eleve = Eleve::findOrFail($id);
        if ($eleve->photo) {
            Storage::disk('public')->delete($eleve->photo);
        }
        $eleve->delete();
        return redirect()->route('eleves.index')
            ->with('success', 'Élève supprimé.');
    }

    /**
     *  Fonction de réinitialiser de mot de passe d'un parent
     */
    public function resetParentPassword($eleveId, $parentId, Request $request)
    {
        $request->validate([
            'new_password' => 'required|string|min:6',
        ]);

        $parent = User::findOrFail($parentId);
        
        // On met à jour le mot de passe
        $parent->password = Hash::make($request->new_password);
        $parent->password_changed = true; // On marque comme changé
        $parent->save();

        // Message de succès
        return redirect()->back()->with('success', 'Mot de passe réinitialisé avec succès pour ' . $parent->name);
    }

    /**
     * Fonction pour associer ou créer un parent pour cet élève
     */
    public function attachParent(Request $request, $id)
    {
        $eleve = Eleve::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telephone' => 'required|string|max:255',
            'lien' => 'required|in:pere,mere,tuteur',
            'password' => 'nullable|string|min:6',
        ]);

        // Vérifier si le parent existe déjà
        $parent = User::where('email', $request->email)->first();

        if (!$parent) {
            // Pour le nouveau parent : On crée un compte
            if (empty($request->password)) {
                $generatedPassword = Str::random(8);
                $passwordToUse = $generatedPassword;
                $message = "✅ Nouveau compte parent créé ! Mot de passe :{$generatedPassword}";
            } else {
                $passwordToUse = $request->password;
                $message = "✅ Nouveau compte parent créé avec le mot de passe fourni !";
            }
            
            $parent = User::create([
                'name' => $request->name,
                'prenom' => $request->prenom,
                'email' => $request->email,
                'telephone' => $request->telephone,
                'role' => 'parent',
                'password' => Hash::make($passwordToUse),
                'password_changed' => $request->password ? true : false,
            ]);
        } else {
            // Si le parent existe: On ne touche pas au mot de passe
            $message = '✅ Parent existant associé avec succès ! Son mot de passe reste inchangé.';
        }

        // Associer l'élève (si pas déjà associé)
        if (!$eleve->parents()->where('parent_id', $parent->id)->exists()) {
            $eleve->parents()->attach($parent->id, ['lien' => $request->lien]);
            return redirect()->back()->with('success', $message);
        }

        return redirect()->back()->withErrors(['error' => 'Ce parent est déjà associé à cet élève.']);
    }
    /**
     * Fonction de retrait du lien d'accès entre un parent et l'élève
     */
    public function detachParent($id, $parent_id)
    {
        $eleve = Eleve::findOrFail($id);
        
        $eleve->parents()->detach($parent_id);

        return redirect()->back()->with('success', 'L\'accès mobile de ce parent a été retiré.');
    }
}