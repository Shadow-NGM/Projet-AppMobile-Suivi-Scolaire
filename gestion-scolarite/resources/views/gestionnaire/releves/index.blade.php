@extends('layouts.gestionnaire')

@section('title', 'Relevés de Notes')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/gestionnaire/releve.css') }}">
@endsection

@section('content')
<div class="releve-card">
    <h2 class="releve-title">Relevés de Notes / Bulletins</h2>

    {{-- On choisit la classe pour charger les élèves --}}
    <form method="GET" action="{{ route('releves.index') }}">
        <div class="releve-filter">
            <div class="form-group">
                <label>Classe</label>
                <select name="ecole_classe_id" onchange="this.form.submit()">
                    <option value="">-- Choisir une classe --</option>
                    @foreach($classes as $classe)
                        <option value="{{ $classe->id }}"
                            {{ request('ecole_classe_id') == $classe->id ? 'selected' : '' }}>
                            {{ $classe->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </form>

    {{-- les boutons d'accès globaux s'activent si la classe contient des élèves --}}
    @if($eleves->isNotEmpty())

        @php
            // Extraction propre et sécurisée de l'ID de la classe active depuis la collection Eloquent
            $activeClasseId = $eleves->first()->ecole_classe_id;
        @endphp

        {{-- Liens d'accès globaux aux Notes et au Classement --}}
        <div style="display: flex; gap: 15px; margin: 20px 0; padding: 15px; background: #f8f9fa; border: 1px solid #e2e8f0; border-radius: 6px;">
            
            <a href="{{ route('gestionnaire.notes.index', ['ecole_classe_id' => $activeClasseId]) }}" 
               style="background-color: #3498db; color: white; text-decoration: none; padding: 10px 18px; border-radius: 4px; font-weight: 600; font-size: 14px; display: inline-flex; align-items: center; gap: 8px;">
                📊 Consulter les Notes de la classe
            </a>

            <a href="/gestionnaire/classes/{{ $activeClasseId }}/classement?trimestre=1&annee_scolaire=2025-2026" 
                style="background-color: #e67e22; color: white; text-decoration: none; padding: 10px 18px; border-radius: 4px; font-weight: 600; font-size: 14px; display: inline-flex; align-items: center; gap: 8px;">
                🏆 Voir le Classement Global
            </a>                       
        </div>

        {{-- on choisit l'élève, le trimestre, l'année pour le bulletin individuel --}}
        <form method="GET" action="{{ route('releves.show') }}">
            <div class="releve-filter">
                <div class="form-group">
                    <label>Élève *</label>
                    <select name="eleve_id" required>
                        <option value="">-- Choisir --</option>
                        @foreach($eleves as $eleve)
                            <option value="{{ $eleve->id }}">
                                {{ $eleve->nom }} {{ $eleve->prenom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Trimestre *</label>
                    <select name="trimestre" required>
                        <option value="">-- Choisir --</option>
                        <option value="1">1er Trimestre</option>
                        <option value="2">2ème Trimestre</option>
                        <option value="3">3ème Trimestre</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Année scolaire *</label>
                    <input type="text" name="annee_scolaire" value="2025-2026" required>
                </div>

                <button type="submit" class="btn-filtrer">
                    Voir le bulletin
                </button>
            </div>
        </form>
    @elseif(request('ecole_classe_id'))
        {{-- Cas alternatif : La classe est sélectionnée mais elle ne contient aucun élève en base de données --}}
        <div style="margin: 20px 0; padding: 15px; background: #fff5f5; border: 1px solid #feb2b2; border-radius: 6px; color: #c53030; font-size: 14px; font-weight: 500;">
            ⚠️ Aucun élève n'est inscrit dans cette classe pour le moment. Impossible de charger les notes ou les classements.
        </div>
    @endif

</div>
@endsection