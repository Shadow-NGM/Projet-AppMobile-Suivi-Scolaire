@extends('layouts.gestionnaire')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/gestionnaire/enseignant.css') }}">
@endsection

@section('content')
<div class="ens-form-card">
    <h2 class="ens-form-title">Modifier le Profil Enseignant</h2>
    
    <form action="{{ route('enseignants.update', $enseignant->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="ens-form-group">
            <label for="name">Nom Complet *</label>
            <input type="text" name="name" id="name" class="ens-form-control" value="{{ old('name', $enseignant->name) }}" required>
            @error('name') <span class="ens-error">{{ $message }}</span> @enderror
        </div>

        <div class="ens-form-group">
            <label for="email">Adresse Email *</label>
            <input type="email" name="email" id="email" class="ens-form-control" value="{{ old('email', $enseignant->email) }}" required>
            @error('email') <span class="ens-error">{{ $message }}</span> @enderror
        </div>

        <div class="ens-form-group">
            <label for="telephone">Numéro de Téléphone</label>
            <input type="text" name="telephone" id="telephone" class="ens-form-control" placeholder="Ex: +226 70 00 00 00" value="{{ old('telephone', $enseignant->telephone) }}">
            @error('telephone') <span class="ens-error">{{ $message }}</span> @enderror
        </div>

        <div class="ens-form-actions">
            <button type="submit" class="btn-ens-submit" style="background-color: #3498db;">Mettre à jour</button>
            <a href="{{ route('enseignants.index') }}" class="btn-ens-cancel">Annuler</a>
        </div>
    </form>
</div>
@endsection