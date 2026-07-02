@extends('layouts.gestionnaire')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/gestionnaire/matieres.css') }}">
@endsection

@section('content')
<div class="form-card-container">
    <h2 class="form-title">Modifier la Matière</h2>
    <p class="form-subtitle">Modifiez le nom de la matière générale ci-dessous.</p>

    <form action="{{ route('matieres.update', $matiere->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label line-height for="nom">Nom de la matière *</label>
            <input type="text" name="nom" id="nom" class="form-control" value="{{ old('nom', $matiere->nom) }}" required>
            @error('nom') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-submit">Enregistrer les modifications</button>
            <a href="{{ route('matieres.index') }}" class="btn-cancel">Annuler</a>
        </div>
    </form>
</div>
@endsection