@extends('layouts.gestionnaire')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/gestionnaire/paiement.css') }}">
@endsection

@section('content')
<div class="card paiement-wrapper">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Historique des Paiements</h2>
        <a href="{{ route('paiements.create') }}" class="btn-primary">+ Nouveau Versement</a>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>Référence Reçu</th>
                    <th>Élève</th>
                    <th>Classe</th>
                    <th>Montant Versé</th>
                    <th>Date</th>
                    <th style="text-align: center;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($paiements as $p)
                    <tr>
                        <td><code>{{ $p->reference_recu ?? 'REC-'.$p->id }}</code></td>
                        <td><strong>{{ $p->eleve->nom }}</strong> {{ $p->eleve->prenom }}</td>
                        <td>{{ $p->eleve->classe->nom }}</td>
                        <td><span class="amount-badge">{{ number_format($p->montant, 0, ',', ' ') }} FCFA</span></td>
                        <td>{{ $p->created_at->format('d/m/Y') }}</td>
                        <td style="text-align: center;">
                            <a href="{{ route('paiements.recu', $p->id) }}" target="_blank" class="btn-action-recu">Voir le Reçu</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; color: #777; padding: 25px;">Aucun paiement enregistré pour l'instant.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection