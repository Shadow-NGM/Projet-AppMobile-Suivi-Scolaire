@extends('layouts.gestionnaire')

@section('title', 'Créer une Classe')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/gestionnaire/classe.css') }}">
@endsection

@section('content')
<div class="classe-card">
    <h2 class="classe-title">Créer une Nouvelle Classe</h2>
    <p style="color: #666; font-size: 14px; margin-bottom: 20px;">Définissez d'abord les paramètres de base de la classe avant d'y affecter des matières ou des élèves.</p>
    
    <form action="{{ route('classes.store') }}" method="POST">
        @csrf
        
        <div class="classe-group">
            <label for="nom">Nom de la Classe *</label>
            <input type="text" name="nom" id="nom" class="classe-control" placeholder="Ex: CP1, CE1, CM2..." value="{{ old('nom') }}" required>
            @error('nom') <span class="classe-error">{{ $message }}</span> @enderror
        </div>

        <div class="classe-group">
            <label for="frais_scolarite">Frais de Scolarité Annuels (FCFA) *</label>
            <input type="number" name="frais_scolarite" id="frais_scolarite" min="0" class="classe-control" placeholder="Ex: 150000" value="{{ old('frais_scolarite') }}" required>
            @error('frais_scolarite') <span class="classe-error">{{ $message }}</span> @enderror
        </div>

        <div class="classe-group">
            <label for="annee_scolaire">Année Scolaire *</label>
            <input type="text" name="annee_scolaire" id="annee_scolaire" class="classe-control" placeholder="Ex: 2025-2026" value="{{ old('annee_scolaire', '2025-2026') }}" required>
            @error('annee_scolaire') <span class="classe-error">{{ $message }}</span> @enderror
        </div>

        <div class="classe-actions">
            <button type="submit" class="btn-classe-submit">Créer la classe</button>
            <a href="{{ route('classes.index') }}" class="btn-classe-cancel">Annuler</a>
        </div>
    </form>
</div>
@endsection