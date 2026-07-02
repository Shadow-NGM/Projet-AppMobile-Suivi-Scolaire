<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Models\EcoleClasse;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;

class AnnonceController extends Controller
{
    public function index()
    {
        $annonces = Annonce::with('classe')->orderBy('created_at', 'desc')->paginate(10);
        return view('gestionnaire.annonces.index', compact('annonces'));
    }

    public function create()
    {
        $classes = EcoleClasse::orderBy('nom')->get();
        return view('gestionnaire.annonces.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'contenu' => 'required|string',
            'type' => 'required|in:generale,classe',
            'ecole_classe_id' => 'required_if:type,classe|nullable|exists:ecole_classes,id',
            'date_publication' => 'required|date|after_or_equal:today',
        ]);

        
        $annonce = Annonce::create([
            'titre' => $request->input('titre'),
            'message' => $request->input('contenu'),
            'type' => $request->input('type'),
            'ecole_classe_id' => $request->input('type') === 'generale' ? null : $request->input('ecole_classe_id'),
            'date_publication' => $request->input('date_publication'),
        ]);

        
        $this->creerNotifications($annonce);

        return redirect()->route('annonces.index')
            ->with('success', 'Annonce publiée avec succès.');
    }

    public function destroy($id)
    {
        $annonce = Annonce::findOrFail($id);
        $annonce->notifications()->delete();
        $annonce->delete();

        return redirect()->route('annonces.index')
            ->with('success', 'Annonce supprimée.');
    }

    /**
     * On Crée les notifications pour les utilisateurs concernés
     */
    private function creerNotifications($annonce)
    {
        if ($annonce->type === 'generale') {
            // Tous les utilisateurs
            $users = User::all();
        } else {
            // Utilisateurs liés à cette classe
            $users = User::where('role', 'gestionnaire')
                ->orWhereHas('eleves', function ($query) use ($annonce) {
                    $query->where('ecole_classe_id', $annonce->ecole_classe_id);
                })
                ->orWhereHas('enfants', function ($query) use ($annonce) {
                    $query->where('ecole_classe_id', $annonce->ecole_classe_id);
                })
                ->get();
        }

        foreach ($users as $user) {
            Notification::create([
                'user_id' => $user->id,
                'annonce_id' => $annonce->id,
                'lu' => false,
            ]);
        }
    }
}