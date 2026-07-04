@extends('layouts.gestionnaire')

@section('title', 'Modifier l\'Élève & Comptes Parents')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/gestionnaire/eleve.css') }}">
@endsection

@section('content')
<div class="eleve-card">
    <h2 class="eleve-title">Modifier la fiche de l'élève</h2>
    <p class="eleve-subtitle">Mettez à jour les informations de l'élève et gérez les comptes parents associés pour l'application mobile.</p>

    @if ($errors->any())
        <div class="error-box" style="background: #fce8e6; color: #c5221f; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
            <ul class="error-list" style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div style="background: #e6f4ea; color: #1e7e34; padding: 15px; border-radius: 4px; margin-bottom: 20px; font-weight: bold;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('eleves.update', $eleve->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <h3 class="eleve-section-title">1. État Civil de l'Élève</h3>
        <div class="eleve-grid-2">
            <div class="form-group">
                <label for="nom">Nom de l'élève *</label>
                <input type="text" id="nom" name="nom" class="form-control" value="{{ old('nom', $eleve->nom) }}" required>
            </div>
            <div class="form-group">
                <label for="prenom">Prénom de l'élève *</label>
                <input type="text" id="prenom" name="prenom" class="form-control" value="{{ old('prenom', $eleve->prenom) }}" required>
            </div>
        </div>

        <div class="eleve-grid-2">
            <div class="form-group">
                <label for="date_naissance">Date de naissance *</label>
                <input type="date" id="date_naissance" name="date_naissance" class="form-control" value="{{ old('date_naissance', $eleve->date_naissance) }}" required>
            </div>
            <div class="form-group">
                <label for="sexe">Sexe *</label>
                <select id="sexe" name="sexe" class="form-control" required>
                    <option value="M" {{ old('sexe', $eleve->sexe) == 'M' ? 'selected' : '' }}>Masculin (M)</option>
                    <option value="F" {{ old('sexe', $eleve->sexe) == 'F' ? 'selected' : '' }}>Féminin (F)</option>
                </select>
            </div>
        </div>

        <div class="eleve-grid-2">
            <div class="form-group">
                <label for="photo">Remplacer la photo d'identité (Optionnel)</label>
                <input type="file" id="photo" name="photo" class="form-control" accept="image/*">
                @if($eleve->photo)
                    <div style="margin-top: 8px; font-size: 12px; color: #666;">
                        📷 Une photo existe déjà pour cet élève.
                    </div>
                @endif
            </div>
            <div class="form-group">
                <label for="adresse">Adresse de résidence</label>
                <input type="text" id="adresse" name="adresse" class="form-control" placeholder="ex: Secteur 15, Ouagadougou" value="{{ old('adresse', $eleve->adresse) }}">
            </div>
        </div>

        <h3 class="eleve-section-title">2. Inscription & Paramètres Académiques</h3>
        <div class="eleve-grid-2">
            <div class="form-group">
                <label for="ecole_classe_id">Classe d'affectation *</label>
                <select id="ecole_classe_id" name="ecole_classe_id" class="form-control" required>
                    @foreach($classes as $classe)
                        <option value="{{ $classe->id }}" {{ old('ecole_classe_id', $eleve->ecole_classe_id) == $classe->id ? 'selected' : '' }}>{{ $classe->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="statut_scolaire">Statut Scolaire *</label>
                <select id="statut_scolaire" name="statut_scolaire" class="form-control" required>
                    <option value="actif" {{ old('statut_scolaire', $eleve->statut_scolaire) == 'actif' ? 'selected' : '' }}>Actif</option>
                    <option value="exclu" {{ old('statut_scolaire', $eleve->statut_scolaire) == 'exclu' ? 'selected' : '' }}>Exclu</option>
                    <option value="transfere" {{ old('statut_scolaire', $eleve->statut_scolaire) == 'transfere' ? 'selected' : '' }}>Transféré</option>
                </select>
            </div>
        </div>

        <div class="form-group" style="margin-top: 15px; margin-bottom: 25px;">
            <label class="checkbox-item" style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                <input type="checkbox" name="redouble" value="1" {{ old('redouble', $eleve->redouble) ? 'checked' : '' }} style="width: 16px; height: 16px;">
                <span style="font-size: 14px; color: #333; font-weight: 500;">Cet élève est redoublant dans cette classe</span>
            </label>
        </div>

        <div class="form-actions" style="margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px dashed #eee;">
            <button type="submit" class="btn-submit">Mettre à jour l'élève uniquement</button>
            <a href="{{ route('eleves.index') }}" class="btn-cancel">Annuler</a>
        </div>
    </form>

    <h3 class="eleve-section-title" style="margin-top: 20px;">3. Comptes Parents / Tuteurs Connectés (Mobile)</h3>
    
    <div class="parents-associes-list" style="margin-bottom: 25px;">
        @forelse($eleve->parents ?? [] as $parent)
            <div style="background: #f8f9fa; padding: 15px; border-radius: 6px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; border-left: 4px solid #1a73e8;">
                <div>
                    <strong style="color: #2c3e50; display: block; font-size: 15px;">
                        {{ strtoupper($parent->name) }} {{ $parent->prenom }} 
                        <span style="background: #e8f0fe; color: #1a73e8; font-size: 11px; padding: 2px 8px; border-radius: 12px; margin-left: 5px;">
                            {{ strtoupper($parent->pivot->lien ?? 'tuteur') }}
                        </span>
                    </strong>
                    <span style="font-size: 13px; color: #666;">📧 Email : {{ $parent->email }} | 📞 Contact : {{ $parent->telephone }}</span>
                </div>
                <div>
                    <form action="{{ route('eleves.parents.reset-password', [$eleve->id, $parent->id]) }}" 
                        method="POST" 
                        style="display: flex; gap: 5px; align-items: center;">
                        @csrf
                        @method('PUT')
                        <input type="text" name="new_password" placeholder="Nouveau mot de passe" 
                            style="padding: 5px; border: 1px solid #ddd; border-radius: 4px; font-size: 12px; width: 130px;" 
                            required>
                        <button type="submit" style="background: #f39c12; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; font-size: 12px;">
                            🔑 Réinitialiser
                        </button>
                    </form>
                    <form action="{{ route('eleves.parents.detach', [$eleve->id, $parent->id]) }}" method="POST" onsubmit="return confirm('Retirer l\'accès mobile de ce parent pour cet élève ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: none; border: none; color: #e74c3c; font-weight: bold; cursor: pointer; font-size: 13px;">
                            Retirer l'accès
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <p style="font-size: 14px; color: #7f8c8d; background: #fff8f8; padding: 15px; border-radius: 6px; border-left: 4px solid #f39c12; margin-bottom: 20px;">
                ⚠️ Aucun appareil mobile parent n'est configuré pour suivre cet élève pour le moment.
            </p>
        @endforelse
    </div>

    <div class="ajouter-parent-box" style="background: #f9f9f9; border: 1px solid #e3e3e3; padding: 20px; border-radius: 6px;">
        <h4 style="margin: 0 0 15px 0; color: #333; font-size: 15px;">➕ Ajouter / Associer un autre compte parent pour cet enfant</h4>
        
        <form action="{{ route('eleves.parents.attach', $eleve->id) }}" method="POST">
            @csrf
            <div class="eleve-grid-2" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 150px)); gap: 15px;">
                <div class="form-group">
                    <label for="p_nom" style="font-size: 12px; font-weight: bold;">Nom *</label>
                    <input type="text" id="p_nom" name="name" class="form-control" placeholder="ex: TRAORE" required style="padding: 8px;">
                </div>
                <div class="form-group">
                    <label for="p_prenom" style="font-size: 12px; font-weight: bold;">Prénom *</label>
                    <input type="text" id="p_prenom" name="prenom" class="form-control" placeholder="ex: Mamadou" required style="padding: 8px;">
                </div>
            </div>

            <div class="eleve-grid-2" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 150px)); gap: 15px; margin-top: 10px;">
                <div class="form-group">
                    <label for="p_email" style="font-size: 12px; font-weight: bold;">Adresse Email unique (Identifiant de connexion) *</label>
                    <input type="email" id="p_email" name="email" class="form-control" placeholder="papa@email.com" required style="padding: 8px;">
                </div>
                <div class="form-group">
                    <label for="p_telephone" style="font-size: 12px; font-weight: bold;">Téléphone *</label>
                    <input type="text" id="p_telephone" name="telephone" class="form-control" placeholder="70000000" required style="padding: 8px;">
                </div>
                <div class="form-group">
                    <label for="p_password" style="font-size: 12px; font-weight: bold;">Mot de passe</label>
                    <input type="text" id="p_password" name="password" class="form-control" 
                        placeholder="Laissez vide pour générer auto" style="padding: 8px;">
                    <small style="font-size: 11px; color: #666;">Si vide, un mot de passe sera généré automatiquement</small>
                </div>
            </div>

            <div class="eleve-grid-2" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 150px)); gap: 15px; margin-top: 10px; align-items: flex-end;">
                <div class="form-group">
                    <label for="p_lien" style="font-size: 12px; font-weight: bold;">Lien de parenté *</label>
                    <select id="p_lien" name="lien" class="form-control" required style="padding: 8px;">
                        <option value="pere">Père</option>
                        <option value="mere">Mère</option>
                        <option value="tuteur">Tuteur / Autre</option>
                    </select>
                </div>
                <div class="form-group">
                    <button type="submit" style="background: #2ecc71; color: white; border: none; padding: 10px 15px; border-radius: 4px; font-weight: bold; cursor: pointer; width: 100%; font-size: 13px;">
                        Créer & Associer le compte
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection