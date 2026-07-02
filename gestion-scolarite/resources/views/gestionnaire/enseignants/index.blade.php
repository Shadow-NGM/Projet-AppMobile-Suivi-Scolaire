@extends('layouts.gestionnaire')

@section('title', 'Gestion des Enseignants')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/gestionnaire/enseignant.css') }}">
@endsection

@section('content')
<div class="card ens-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Répertoire des Enseignants</h2>
        <a href="{{ route('enseignants.create') }}" class="btn-primary">+ Ajouter un Enseignant</a>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom Complet</th>
                    <th>Adresse Email</th>
                    <th>Telephone</th>
                    <th style="text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($enseignants as $ens)
                    <tr>
                        <td>{{ $ens->id }}</td>
                        <td><strong>{{ $ens->name }} {{ $ens->prenom }}</strong></td>
                        <td><code>{{ $ens->email }}</code></td>
                        <td><strong>{{ $ens->telephone}}</strong></td>
                        <td style="text-align: center;">
                            <form action="{{ route('enseignants.destroy', $ens->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment retirer cet enseignant du système ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-ens-delete">Retirer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #777; padding: 25px;">Aucun enseignant enregistré pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection