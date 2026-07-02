@extends('layouts.gestionnaire')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/gestionnaire/paiement.css') }}">
@endsection

@section('content')
<div class="paiement-form-container">
    <h2 class="paiement-form-title">Enregistrer un Versement</h2>
    
    <form method="GET" action="{{ route('paiements.create') }}" class="paiement-form-group">
        <label for="ecole_classe_id">Filtrer par Classe pour charger les élèves</label>
        <select name="ecole_classe_id" id="ecole_classe_id" class="paiement-form-control" onchange="this.form.submit()">
            <option value="">-- Choisir une classe --</option>
            @foreach($classes as $classe)
                <option value="{{ $classe->id }}" {{ request('ecole_classe_id') == $classe->id ? 'selected' : '' }}>
                    {{ $classe->nom }}
                </option>
            @endforeach
        </select>
    </form>

    <form action="{{ route('paiements.store') }}" method="POST">
        @csrf
        
        <div class="paiement-form-group">
            <label for="eleve_id">Élève Payeur *</label>
            <select name="eleve_id" id="eleve_id" class="paiement-form-control @error('eleve_id') is-invalid @enderror" required>
                @if($eleves->isEmpty())
                    <option value="">-- Veuillez d'abord choisir une classe ci-dessus --</option>
                @else
                    <option value="">-- Choisir l'élève --</option>
                    @foreach($eleves as $el)
                        <option value="{{ $el->id }}" {{ old('eleve_id') == $el->id ? 'selected' : '' }}>
                            {{ $el->nom }} {{ $el->prenom }}
                        </option>
                    @endforeach
                @endif
            </select>
            @error('eleve_id') <span class="error-feedback">{{ $message }}</span> @enderror
        </div>

        <div class="paiement-form-group">
            <label for="montant">Montant du Versement (FCFA) *</label>
            <input type="number" name="montant" id="montant" min="0" class="paiement-form-control" placeholder="Ex: 50000" value="{{ old('montant') }}" required>
            @error('montant') <span class="error-feedback">{{ $message }}</span> @enderror
        </div>

        <div class="paiement-form-group">
                <label for="date_paiement">Date du paiement *</label>
                <input type="date" name="date_paiement" id="date_paiement" value="{{ old('date_paiement', date('Y-m-d')) }}" required>
        </div>

        <div class="paiement-form-group">
            <label for="annee_scolaire">Année Scolaire *</label>
            <input type="text" name="annee_scolaire" id="annee_scolaire" class="paiement-form-control" placeholder="Ex: 2025-2026" value="{{ old('annee_scolaire', '2025-2026') }}" required>
            @error('annee_scolaire') <span class="error-feedback">{{ $message }}</span> @enderror
        </div>

        <div class="paiement-form-actions">
            <button type="submit" class="btn-paiement-submit">Enregistrer & Générer le reçu</button>
            <a href="{{ route('paiements.index') }}" class="btn-paiement-cancel">Annuler</a>
        </div>
    </form>
</div>
@endsection