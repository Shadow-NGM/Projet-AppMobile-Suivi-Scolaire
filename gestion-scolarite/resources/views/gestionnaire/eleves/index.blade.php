@extends('layouts.gestionnaire')

@section('title', 'Liste des Élèves')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/gestionnaire/eleve.css') }}">
@endsection

@section('content')
<div class="card eleve-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Répertoire des Élèves</h2>
        <a href="{{ route('eleves.create') }}" class="btn-primary">+ Inscrire un Élève</a>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Nom Complet</th>
                    <th>Sexe</th>
                    <th>Classe</th>
                    <th>Statut</th>
                    <th style="text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($eleves as $eleve)
                    <tr>
                        <td>
                            @if($eleve->photo)
                                <img src="{{ asset('storage/' . $eleve->photo) }}" alt="Photo" class="avatar-table">
                            @else
                                <img src="{{ asset('images/default-avatar.png') }}" alt="Défaut" class="avatar-table">
                            @endif
                        </td>
                        <td><strong>{{ $eleve->nom }}</strong> {{ $eleve->prenom }}</td>
                        <td>{{ $eleve->sexe }}</td>
                        <td>{{ $eleve->classe->nom ?? 'N/A' }}</td>
                        <td>
                            <span class="status-badge status-{{ $eleve->statut_scolaire }}">
                                {{ $eleve->statut_scolaire }}
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('eleves.show', $eleve->id) }}" class="btn-small-view">Fiche</a>
                                <a href="{{ route('eleves.edit', $eleve->id) }}" class="btn-small-edit">Modifier</a>
                                <form action="{{ route('eleves.destroy', $eleve->id) }}" method="POST" onsubmit="return confirm('Supprimer définitivement cet élève ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-small-delete">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: #777; padding: 25px;">Aucun élève inscrit pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div style="margin-top: 15px;">
        {{ $eleves->links() }}
    </div>
</div>
@endsection