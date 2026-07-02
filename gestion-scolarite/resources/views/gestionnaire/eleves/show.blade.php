@extends('layouts.gestionnaire')

@section('title', 'Fiche Élève')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/gestionnaire/eleve.css') }}">
@endsection

@section('content')
<div class="eleve-card">
    <!-- ===== EN-TÊTE AVEC PHOTO ===== -->
    <div class="profile-header">
        @if($eleve->photo)
            <img src="{{ asset('storage/' . $eleve->photo) }}" alt="Avatar" class="profile-avatar">
        @else
            <img src="{{ asset('images/default-avatar.png') }}" alt="Défaut" class="profile-avatar">
        @endif
        <div class="profile-info">
            <h1>{{ $eleve->nom }} {{ $eleve->prenom }}</h1>
            <span class="status-badge status-{{ $eleve->statut_scolaire }}">{{ $eleve->statut_scolaire }}</span>
            @if($eleve->redouble)
                <span class="status-badge" style="background-color: #fff3e0; color: #e65100; margin-left: 5px;">Redoublant</span>
            @endif
        </div>
    </div>

    <!-- ===== INFORMATIONS DE L'ÉLÈVE ===== -->
    <div class="profile-meta-grid">
        <div class="meta-box">
            <h4>Classe Actuelle</h4>
            <p>{{ $eleve->classe->nom ?? 'Non assignée' }}</p>
        </div>
        <div class="meta-box">
            <h4>Date de Naissance</h4>
            <p>{{ \Carbon\Carbon::parse($eleve->date_naissance)->format('d/m/Y') }}</p>
        </div>
        <div class="meta-box">
            <h4>Sexe</h4>
            <p>{{ $eleve->sexe == 'M' ? 'Masculin' : 'Féminin' }}</p>
        </div>
        <div class="meta-box">
            <h4>Adresse de Résidence</h4>
            <p>{{ $eleve->adresse ?? 'Non renseignée' }}</p>
        </div>
    </div>

    <!-- ===== 🆕 COMPTES PARENTS LIÉS (MOBILE) ===== -->
    <h3 class="eleve-section-title" style="margin-top: 24px;">
        📱 Comptes Parents (Accès Mobile)
        <span style="font-size: 12px; font-weight: normal; color: #6c757d;">
            ({{ $eleve->parents->count() }} lié(s))
        </span>
    </h3>

    @if($eleve->parents->isEmpty())
        <div style="background: #f8f9fa; padding: 16px; border-radius: 8px; text-align: center; color: #6c757d;">
            Aucun compte parent associé à cet élève.
            <br>
            <a href="{{ route('eleves.edit', $eleve->id) }}" class="btn-submit" style="display: inline-block; margin-top: 8px; text-decoration: none;">
                + Ajouter un parent
            </a>
        </div>
    @else
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; margin-top: 8px;">
                <thead>
                    <tr style="background: #f1f3f5; text-align: left;">
                        <th style="padding: 10px 12px; border-bottom: 2px solid #dee2e6;">Nom</th>
                        <th style="padding: 10px 12px; border-bottom: 2px solid #dee2e6;">Prénom</th>
                        <th style="padding: 10px 12px; border-bottom: 2px solid #dee2e6;">Email</th>
                        <th style="padding: 10px 12px; border-bottom: 2px solid #dee2e6;">Téléphone</th>
                        <th style="padding: 10px 12px; border-bottom: 2px solid #dee2e6;">Lien</th>
                        <th style="padding: 10px 12px; border-bottom: 2px solid #dee2e6;">Statut</th>
                        <th style="padding: 10px 12px; border-bottom: 2px solid #dee2e6;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($eleve->parents as $parent)
                        <tr style="border-bottom: 1px solid #dee2e6;">
                            <td style="padding: 10px 12px;">{{ $parent->name }}</td>
                            <td style="padding: 10px 12px;">{{ $parent->prenom }}</td>
                            <td style="padding: 10px 12px;">
                                <a href="mailto:{{ $parent->email }}">{{ $parent->email }}</a>
                            </td>
                            <td style="padding: 10px 12px;">{{ $parent->telephone ?? 'N/A' }}</td>
                            <td style="padding: 10px 12px;">
                                <span style="background: #e3f2fd; color: #0d47a1; padding: 2px 10px; border-radius: 12px; font-size: 12px;">
                                    {{ ucfirst($parent->pivot->lien ?? 'tuteur') }}
                                </span>
                            </td>
                            <td style="padding: 10px 12px;">
                                @if($parent->password_changed)
                                    <span style="color: #28a745; font-weight: 500;">✅ Activé</span>
                                @else
                                    <span style="color: #ffc107; font-weight: 500;">⏳ En attente</span>
                                @endif
                            </td>
                            <td style="padding: 10px 12px;">
                                <form action="{{ route('eleves.parents.detach', [$eleve->id, $parent->id]) }}" method="POST" 
                                      onsubmit="return confirm('Retirer l\'accès mobile à {{ $parent->prenom }} {{ $parent->name }} ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: none; border: none; color: #dc3545; cursor: pointer; font-size: 14px;">
                                        🔗 Retirer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- ===== BOUTONS D'ACTION ===== -->
    <div class="form-actions" style="margin-top: 24px;">
        <a href="{{ route('eleves.edit', $eleve->id) }}" class="btn-submit" style="text-decoration: none; text-align: center;">Modifier le dossier</a>
        <a href="{{ route('eleves.index') }}" class="btn-cancel">Retour à la liste</a>
    </div>
</div>
@endsection