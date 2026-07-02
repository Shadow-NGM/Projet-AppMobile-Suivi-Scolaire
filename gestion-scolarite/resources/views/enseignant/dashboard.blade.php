@extends('layouts.enseignant')

@section('title', 'Tableau de Bord')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/enseignant/notes.css') }}">
@endsection

@section('content')
<div class="notes-card">
    <h2 class="notes-title">Mes Classes Affectées</h2>
    <p class="notes-subtitle">Année scolaire {{ $anneeScolaireDynamique ?? '2025-2026' }} — Gérez les livrets de notes par élève.</p>

    @if($affectations->isEmpty())
        <p style="color:#7f8c8d;text-align:center;padding:30px;">
            Aucune classe affectée pour cette année. Contactez le gestionnaire.
        </p>
    @else
        <div class="classe-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px; margin-top: 20px;">
            @foreach($affectations as $aff)
                <div class="classe-item" style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; display: flex; flex-direction: column; justify-content: space-between;">
                    
                    <div>
                        <h3 style="margin-top: 0; color: #2c3e50;">{{ $aff->classe->nom }}</h3>
                        <p style="color: #7f8c8d; font-size: 13px; margin-bottom: 15px;">Période active : {{ $aff->annee_scolaire }}</p>
                        
                        <!-- LISTE DES ÉLÈVES POUR LA SAISIE INDIVIDUELLE -->
                        <h4 style="font-size: 14px; color: #34495e; border-bottom: 1px solid #edf2f7; padding-bottom: 5px; margin-bottom: 10px;">
                            Sélectionner un élève :
                        </h4>
                        <ul style="list-style: none; padding: 0; margin: 0 max-height: 200px; overflow-y: auto;">
                            @forelse($aff->classe->eleves as $eleve)
                                <li style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; border-bottom: 1px solid #f7fafc;">
                                    <span style="font-size: 14px;">
                                        <strong>{{ strtoupper($eleve->nom) }}</strong> {{ $eleve->prenom }}
                                    </span>
                                    <!-- ICI : Le bon lien vers le create avec 'eleve_id' -->
                                    <a href="{{ route('notes.create', ['eleve_id' => $eleve->id, 'trimestre' => 1]) }}" 
                                       style="font-size: 11px; padding: 4px 8px; background: #3498db; color: white; text-decoration: none; border-radius: 4px; font-weight: bold;">
                                        📝 Noter
                                    </a>
                                </li>
                            @empty
                                <li style="color: #cbd5e0; font-style: italic; font-size: 13px; padding: 10px 0;">
                                    Aucun élève dans cette classe.
                                </li>
                            @endforelse
                        </ul>
                    </div>

                    <!-- BOUTON CLASSEMENT GLOBAL DE LA CLASSE -->
                    <div style="margin-top: 15px; border-top: 1px solid #edf2f7; padding-top: 12px;">
                        <a href="{{ route('notes.classement', [
                                'ecole_classe_id' => $aff->ecole_classe_id,
                                'trimestre'       => 1,
                                'annee_scolaire'  => $aff->annee_scolaire
                            ]) }}"
                            class="btn-saisir" style="background:#2ecc71; display: block; text-align: center; text-decoration: none; color: white; padding: 8px; border-radius: 4px; font-weight: bold; font-size: 13px;">
                            🏆 Voir le Classement Global
                        </a>
                    </div>

                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection