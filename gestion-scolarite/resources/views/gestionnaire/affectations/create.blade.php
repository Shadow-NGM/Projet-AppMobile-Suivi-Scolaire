@extends('layouts.gestionnaire')

@section('title', 'Nouvelle Affectation')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/gestionnaire/affectation.css') }}">
@endsection

@section('content')
<div class="aff-card">
    <h2 class="aff-title">Affecter un Enseignant à une Classe</h2>
    <p class="aff-subtitle">Associez un enseignant à une classe pour l'année scolaire en cours.</p>

    @if(session('error'))
        <div style="background:#fde8e8; color:#c53030; padding:12px; border-radius:6px; margin-bottom:20px; font-size:14px; border:1px solid #f8b4b4;">
            ⚠️ {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('affectations.store') }}" method="POST">
        @csrf

        <div class="aff-group">
            <label for="enseignant_id">Enseignant *</label>
            <select name="enseignant_id" id="enseignant_id" class="aff-control" required>
                <option value="">-- Choisir un enseignant --</option>
                @foreach($enseignants as $ens)
                    <option value="{{ $ens->id }}" {{ old('enseignant_id') == $ens->id ? 'selected' : '' }}>
                        {{ $ens->name }} {{ $ens->prenom }} ({{ $ens->email }})
                    </option>
                @endforeach
            </select>
            @error('enseignant_id') <span style="color:#e74c3c; font-size:12px;">{{ $message }}</span> @enderror
        </div>

        <div class="aff-group">
            <label for="ecole_classe_id">Classe *</label>
            <select name="ecole_classe_id" id="ecole_classe_id" class="aff-control" required>
                <option value="">-- Choisir une classe --</option>
                @foreach($classes as $classe)
                    <option value="{{ $classe->id }}" {{ old('ecole_classe_id') == $classe->id ? 'selected' : '' }}>
                        {{ $classe->nom }} ({{ $classe->annee_scolaire }})
                    </option>
                @endforeach
            </select>
            @error('ecole_classe_id') <span style="color:#e74c3c; font-size:12px;">{{ $message }}</span> @enderror
        </div>

        <div class="aff-group">
            <label for="annee_scolaire">Année Scolaire *</label>
            <input type="text" name="annee_scolaire" id="annee_scolaire" class="aff-control" placeholder="Ex: 2025-2026" value="{{ old('annee_scolaire', '2025-2026') }}" required>
            @error('annee_scolaire') <span style="color:#e74c3c; font-size:12px;">{{ $message }}</span> @enderror
        </div>

        <div class="aff-group" style="margin-top: 25px; margin-bottom: 25px;">
            <label class="checkbox-container">
                <input type="checkbox" name="titulaire" value="1" {{ old('titulaire') ? 'checked' : '' }}>
                Définir comme Enseignant Titulaire (Professeur Principal) de cette classe
            </label>
        </div>

        <div class="aff-actions">
            <button type="submit" class="btn-aff-submit">Valider l'affectation</button>
            <a href="{{ route('affectations.index') }}" class="btn-aff-cancel">Annuler</a>
        </div>
    </form>
</div>
@endsection