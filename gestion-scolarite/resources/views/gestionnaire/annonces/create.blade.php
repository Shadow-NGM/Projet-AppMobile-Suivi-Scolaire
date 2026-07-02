@extends('layouts.gestionnaire')

@section('title', 'Créer une annonce')

@section('content')
<div style="max-width: 700px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <h2 style="color: #333; margin-bottom: 5px;">Nouvelle Diffusion</h2>
    <p style="color: #666; font-size: 14px; margin-bottom: 25px;">Publiez une information à destination des enseignants et des parents.</p>

    @if($errors->any())
        <div style="background: #fce8e6; color: #c5221f; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('annonces.store') }}" method="POST">
        @csrf

        <div style="margin-bottom: 20px;">
            <label for="titre" style="display: block; font-weight: bold; margin-bottom: 8px;">Titre de l'annonce *</label>
            <input type="text" id="titre" name="titre" value="{{ old('titre') }}" placeholder="ex: Réunion parents-professeurs, Report des cours..." required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 20px;">
            <label for="type" style="display: block; font-weight: bold; margin-bottom: 8px;">Portée de l'annonce *</label>
            <select name="type" id="type" onchange="toggleClasseSelect()" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;" required>
                <option value="generale" {{ old('type') == 'generale' ? 'selected' : '' }}>Globale (Toute l'école)</option>
                <option value="classe" {{ old('type') == 'classe' ? 'selected' : '' }}>Ciblée (Une classe spécifique)</option>
            </select>
        </div>

        <!-- Ce bloc s'affiche ou se cache selon le choix ci-dessus -->
        <div id="bloc-classe" style="margin-bottom: 20px; display: {{ old('type') == 'classe' ? 'block' : 'none' }};">
            <label for="ecole_classe_id" style="display: block; font-weight: bold; margin-bottom: 8px;">Sélectionner la classe cible *</label>
            <select name="ecole_classe_id" id="ecole_classe_id" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                <option value="">-- Choisir une classe --</option>
                @foreach($classes as $classe)
                    <option value="{{ $classe->id }}" {{ old('ecole_classe_id') == $classe->id ? 'selected' : '' }}>{{ $classe->nom }}</option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 20px;">
            <label for="contenu" style="display: block; font-weight: bold; margin-bottom: 8px;">Message / Description *</label>
            <textarea id="contenu" name="contenu" rows="6" placeholder="Écrivez le contenu de votre annonce ici..." required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-family: inherit;">{{ old('contenu') }}</textarea>
        </div>

        <div style="margin-bottom: 25px;">
            <label for="date_publication" style="display: block; font-weight: bold; margin-bottom: 8px;">Date de publication *</label>
            <input type="date" id="date_publication" name="date_publication" value="{{ old('date_publication', date('Y-m-d')) }}" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
        </div>

        <div style="display: flex; gap: 15px; justify-content: flex-end; border-top: 1px solid #eee; padding-top: 20px;">
            <a href="{{ route('annonces.index') }}" style="background: #eee; color: #333; padding: 10px 20px; border-radius: 4px; text-decoration: none; font-weight: bold; font-size: 14px;">Annuler</a>
            <button type="submit" style="background: #3498db; color: white; border: none; padding: 10px 25px; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 14px;">Publier immédiatement</button>
        </div>
    </form>
</div>

<script>
    function toggleClasseSelect() {
        var type = document.getElementById('type').value;
        var blocClasse = document.getElementById('bloc-classe');
        if (type === 'classe') {
            blocClasse.style.display = 'block';
        } else {
            blocClasse.style.display = 'none';
        }
    }
</script>
@endsection