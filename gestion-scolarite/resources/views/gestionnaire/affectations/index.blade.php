@extends('layouts.gestionnaire')

@section('title', 'Registre des Affectations')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/gestionnaire/affectation.css') }}">
@endsection

@section('content')
<div class="card" style="margin-top: 15px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Registre des Affectations des Enseignants</h2>
        <a href="{{ route('affectations.create') }}" class="btn-primary">+ Nouvelle Affectation</a>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>Enseignant</th>
                    <th>Classe Assignée</th>
                    <th>Année Scolaire</th>
                    <th>Statut dans la classe</th>
                    <th style="text-align: center;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($affectations as $aff)
                    <tr>
                        <td>
                            <strong>{{ $aff->enseignant->name ?? 'Enseignant supprimé' }} {{ $aff->enseignant->prenom ?? '' }}</strong>
                            <br>
                            <span style="font-size: 12px; color: #7f8c8d;">{{ $aff->enseignant->email ?? '' }}</span>
                        </td>
                        <td>
                            <span style="font-weight: 700; color: #2c3e50;">{{ $aff->classe->nom ?? 'Classe supprimée' }}</span>
                        </td>
                        <td>
                            <span class="badge-annee">{{ $aff->annee_scolaire }}</span>
                        </td>
                        <td>
                            @if($aff->titulaire)
                                <span class="badge-titulaire">⭐ Enseignant Titulaire</span>
                            @else
                                <span class="badge-intervenant">📖 Intervenant</span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            <form action="{{ route('affectations.destroy', $aff->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment annuler cette affectation ? l\'enseignant n\'aura plus accès aux notes de cette classe.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-aff-delete">Annuler l'affectation</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #7f8c8d; padding: 35px;">
                            👋 <strong>Aucune affectation n'a été configurée pour le moment.</strong><br>
                            <span style="font-size: 13px; display: inline-block; margin-top: 8px;">Cliquez sur le bouton en haut à droite pour attribuer des classes à vos enseignants.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection