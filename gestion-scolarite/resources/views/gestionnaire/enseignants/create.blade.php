@extends('layouts.gestionnaire')

@section('title', 'Ajouter un Enseignant')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/gestionnaire/enseignant.css') }}">
@endsection

@section('content')
<div class="ens-card">
    <h2 class="ens-title">Enregistrer un nouvel Enseignant</h2>
    
    <form action="{{ route('enseignants.store') }}" method="POST">
        @csrf
        
        <div class="ens-group">
            <label for="name">Nom *</label>
            <input type="text" name="name" id="name" class="ens-control @error('name') is-invalid @enderror" placeholder="Ex: Kaboré" value="{{ old('name') }}" required>
            @error('name') <span class="ens-error">{{ $message }}</span> @enderror
        </div>

        <div class="ens-group">
            <label for="prenom">Prénom *</label>
            <input type="text" name="prenom" id="prenom" class="ens-control @error('prenom') is-invalid @enderror" placeholder="Ex: Aristide" value="{{ old('prenom') }}" required>
            @error('prenom') <span class="ens-error">{{ $message }}</span> @enderror
        </div>

        <div class="ens-group">
            <label for="email">Adresse Email professionnelle *</label>
            <input type="email" name="email" id="email" class="ens-control @error('email') is-invalid @enderror" placeholder="ex: ali.kabore@ecole.bf" value="{{ old('email') }}" required>
            @error('email') <span class="ens-error">{{ $message }}</span> @enderror
        </div>
                
        <div class="ens-group">
            <label for="telephone">Téléphone</label>
            <input type="tel" name="telephone" id="telephone" class="ens-control @error('telephone') is-invalid @enderror" value="{{ old('telephone') }}" placeholder="Ex: 70 00 00 00">
            <small style="color: #7f8c8d; display: block; margin-top: 4px;">Format: XX XX XX XX</small>
            @error('telephone') <span class="ens-error">{{ $message }}</span> @enderror
        </div>

        <div class="ens-group">
            <label for="password">Mot de passe initial *</label>
            <input type="password" name="password" id="password" class="ens-control @error('password') is-invalid @enderror" placeholder="Définir un mot de passe sécurisé" required>
            <p style="font-size: 11px; color: #7f8c8d; margin-top: 5px; margin-bottom: 0;">
                (Ce mot de passe permettra à l'enseignant de se connecter à son espace personnel pour saisir les notes)
            </p>
            @error('password') <span class="ens-error">{{ $message }}</span> @enderror
        </div>

        <div class="ens-actions">
            <button type="submit" class="btn-ens-submit">Créer le compte enseignant</button>
            <a href="{{ route('enseignants.index') }}" class="btn-ens-cancel">Annuler</a>
        </div>
    </form>
</div>
@endsection