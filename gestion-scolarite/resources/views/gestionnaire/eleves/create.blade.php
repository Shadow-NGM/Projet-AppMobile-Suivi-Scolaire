@extends('layouts.gestionnaire')

@section('title', 'Inscrire un Élève')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/gestionnaire/eleve.css') }}">
@endsection

@section('content')
<div class="eleve-card">
    <h2 class="eleve-title">Inscrire un nouvel élève</h2>
    <p class="eleve-subtitle">Remplissez scrupuleusement la fiche d'inscription.</p>

    @if ($errors->any())
        <div class="error-box">
            <ul class="error-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('eleves.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <h3 class="eleve-section-title">1. État Civil de l'Élève</h3>
        
        <div class="eleve-grid-2">
            <div class="form-group">
                <label for="nom">Nom de l'élève *</label>
                <input type="text" id="nom" name="nom" class="form-control" value="{{ old('nom') }}" required>
            </div>
            <div class="form-group">
                <label for="prenom">Prénom de l'élève *</label>
                <input type="text" id="prenom" name="prenom" class="form-control" value="{{ old('prenom') }}" required>
            </div>
        </div>

        <div class="eleve-grid-2">
            <div class="form-group">
                <label for="date_naissance">Date de naissance *</label>
                <input type="date" id="date_naissance" name="date_naissance" class="form-control" value="{{ old('date_naissance') }}" required>
            </div>
            <div class="form-group">
                <label for="sexe">Sexe *</label>
                <select id="sexe" name="sexe" class="form-control" required>
                    <option value="">-- Choisir --</option>
                    <option value="M" {{ old('sexe') == 'M' ? 'selected' : '' }}>Masculin (M)</option>
                    <option value="F" {{ old('sexe') == 'F' ? 'selected' : '' }}>Féminin (F)</option>
                </select>
            </div>
        </div>

        <div class="eleve-grid-2">
            <div class="form-group">
                <label for="photo">Photo d'identité (Optionnel)</label>
                <input type="file" id="photo" name="photo" class="form-control" accept="image/*">
            </div>
            <div class="form-group">
                <label for="adresse">Adresse de résidence</label>
                <input type="text" id="adresse" name="adresse" class="form-control" placeholder="ex: Secteur 15, Ouagadougou" value="{{ old('adresse') }}">
            </div>
        </div>

        <h3 class="eleve-section-title">2. Informations Parent / Tuteur</h3>

        <div class="form-group" style="margin-bottom: 20px;">
            <label>Type d'association parent *</label>
            <div style="display: flex; gap: 20px; margin-top: 8px;">
                <label style="font-weight: normal; cursor: pointer;">
                    <input type="radio" name="parent_option" value="existant" {{ old('parent_option', 'nouveau') == 'existant' ? 'checked' : '' }} onclick="toggleParentFields()"> 
                    Associer à un parent existant (Fratrie)
                </label>
                <label style="font-weight: normal; cursor: pointer;">
                    <input type="radio" name="parent_option" value="nouveau" {{ old('parent_option', 'nouveau') == 'nouveau' ? 'checked' : '' }} onclick="toggleParentFields()"> 
                    Créer un nouveau compte parent
                </label>
            </div>
        </div>

        <div id="bloc-parent-existant" class="form-group" style="display: none;">
            <label for="parent_id">Sélectionner le parent existant *</label>
            <select id="parent_id" name="parent_id" class="form-control">
                <option value="">-- Choisir un parent déjà enregistré --</option>
                @foreach($parents as $p)
                    <option value="{{ $p->id }}" {{ old('parent_id') == $p->id ? 'selected' : '' }}>
                        {{ $p->name }} {{ $p->prenom }} ({{ $p->email }} / {{ $p->telephone }})
                    </option>
                @endforeach
            </select>
        </div>

        <div id="bloc-parent-nouveau">
            <div class="eleve-grid-2">
                <div class="form-group">
                    <label for="parent_nom">Nom du parent *</label>
                    <input type="text" id="parent_nom" name="parent_nom" class="form-control" value="{{ old('parent_nom') }}">
                </div>
                <div class="form-group">
                    <label for="parent_prenom">Prénom du parent *</label>
                    <input type="text" id="parent_prenom" name="parent_prenom" class="form-control" value="{{ old('parent_prenom') }}">
                </div>
            </div>

            <div class="eleve-grid-2">
                <div class="form-group">
                    <label for="parent_email">Adresse Email * (Sert d'identifiant pour l'app mobile)</label>
                    <input type="email" id="parent_email" name="parent_email" class="form-control" placeholder="exemple@mail.com" value="{{ old('parent_email') }}">
                </div>
                <div class="form-group">
                    <label for="parent_contact">Numéro de téléphone *</label>
                    <input type="text" id="parent_contact" name="parent_contact" class="form-control" placeholder="ex: 70 00 00 00" value="{{ old('parent_contact') }}">
                </div>
            </div>
        </div>

        <div class="form-group" style="margin-top: 15px;">
            <label for="parent_lien">Lien de parenté avec l'élève *</label>
            <select id="parent_lien" name="parent_lien" class="form-control" required>
                <option value="pere" {{ old('parent_lien') == 'pere' ? 'selected' : '' }}>Père</option>
                <option value="mere" {{ old('parent_lien') == 'mere' ? 'selected' : '' }}>Mère</option>
                <option value="tuteur" {{ old('parent_lien') == 'tuteur' ? 'selected' : '' }}>Tuteur / Autre</option>
            </select>
        </div>

        <h3 class="eleve-section-title">3. Inscription Scolaire</h3>
        
        <div class="form-group" style="margin-bottom: 25px;">
            <label for="ecole_classe_id">Classe d'affectation *</label>
            <select id="ecole_classe_id" name="ecole_classe_id" class="form-control" required>
                <option value="">-- Sélectionner la classe --</option>
                @foreach($classes as $classe)
                    <option value="{{ $classe->id }}" {{ old('ecole_classe_id') == $classe->id ? 'selected' : '' }}>{{ $classe->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-submit">Valider l'inscription</button>
            <a href="{{ route('eleves.index') }}" class="btn-cancel">Annuler</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function toggleParentFields() {
        const option = document.querySelector('input[name="parent_option"]:checked').value;
        const blocExistant = document.getElementById('bloc-parent-existant');
        const blocNouveau = document.getElementById('bloc-parent-nouveau');

        if (option === 'existant') {
            blocExistant.style.with = 'block'; // Fallback display standard
            blocExistant.style.display = 'block';
            blocNouveau.style.display = 'none';
        } else {
            blocExistant.style.display = 'none';
            blocNouveau.style.display = 'block';
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        toggleParentFields();
    });
</script>
@endpush