@extends('layouts.gestionnaire')

@section('title', 'Liste des Classes')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/gestionnaire/classe.css') }}">
@endsection

@section('content')
<div class="card classe-wrapper">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Configuration des Classes</h2>
        <a href="{{ route('classes.create') }}" class="btn-primary">+ Nouvelle Classe</a>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom de la Classe</th>
                    <th>Frais de Scolarité</th>
                    <th>Année Scolaire</th>
                    <th style="text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($classes as $classe)
                    <tr>
                        <td>{{ $classe->id }}</td>
                        <td><strong>{{ $classe->nom }}</strong></td>
                        <td><span class="badge-scolarite">{{ number_format($classe->frais_scolarite, 0, ',', ' ') }} FCFA</span></td>
                        <td><span class="badge-annee">{{ $classe->annee_scolaire }}</span></td>
                        
                        <td style="text-align: center;">
                            <div style="display: flex; gap: 8px; justify-content: center; align-items: center;">
                                <a href="{{ route('classe_matieres.index') }}" class="btn-primary" style="background-color: #2ecc71; padding: 6px 12px; font-size: 12px; text-decoration: none; border-radius: 4px;">
                                    ⚙️ Programme
                                </a>

                                <a href="{{ route('gestionnaire.notes.index', $classe->id) }}" style="background-color: #3498db; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 12px; font-weight: bold;">
                                    📊 Voir les Notes
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #7f8c8d; padding: 40px;">
                            👋 <strong>Aucune classe n'est encore enregistrée.</strong><br>
                            <span style="font-size: 13px; display: inline-block; margin-top: 8px;">Cliquez sur le bouton <strong>"+ Nouvelle Classe"</strong> en haut à droite pour ajouter votre première classe (ex: CP1, CE1...).</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection