@extends('layouts.gestionnaire')

@section('title', 'Tableau de Bord')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/gestionnaire/dashboard.css') }}">
@endsection

@section('content')
<div>
    <h2>Tableau de Bord - Gestion Financière</h2>
    <p style="color: #7f8c8d; margin-top: -10px; margin-bottom: 25px;">Année Académique : <strong>2025-2026</strong></p>

    <div class="dash-grid">
        <div class="dash-card card-attendus">
            <h3>Frais Scolarité Attendus</h3>
            <p class="number">{{ number_format($fraisAttendus, 0, ',', ' ') }} FCFA</p>
        </div>

        <div class="dash-card card-collectes">
            <h3>Frais Collectés (Encaissés)</h3>
            <p class="number" style="color: #2ecc71;">{{ number_format($fraisCollectes, 0, ',', ' ') }} FCFA</p>
        </div>

        <div class="dash-card card-restant">
            <h3>Reste à Recouvrer Global</h3>
            <p class="number" style="color: #e74c3c;">{{ number_format($resteAPayerGlobal, 0, ',', ' ') }} FCFA</p>
        </div>
    </div>

    <div class="card" style="margin-top: 20px;">
        <h3 class="dash-section-title">
            <span>Élèves en retard de paiement (Solde Restant > 0)</span>
            <span class="badge-count">{{ count($elevesEnRetard) }}</span>
        </h3>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Nom Complet</th>
                        <th>Classe</th>
                        <th style="text-align: right;">Frais Scolarité</th>
                        <th style="text-align: right;">Total Versé</th>
                        <th style="text-align: right;">Reste à Payer</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($elevesEnRetard as $item)
                        <tr>
                            <td><strong>{{ $item['nom'] }}</strong> {{ $item['prenom'] }}</td>
                            <td><span class="badge-classe" style="background-color: #f1f2f6; color: #2c3e50; padding: 4px 8px; border-radius: 4px; font-weight: 600;">{{ $item['classe'] }}</span></td>
                            <td style="text-align: right;">
                                <span class="badge-dash-money money-total">{{ number_format($item['frais_total'], 0, ',', ' ') }} FCFA</span>
                            </td>
                            <td style="text-align: right;">
                                <span class="badge-dash-money money-verse">{{ number_format($item['total_verse'], 0, ',', ' ') }} FCFA</span>
                            </td>
                            <td style="text-align: right;">
                                <span class="badge-dash-money money-reste">{{ number_format($item['reste_a_payer'], 0, ',', ' ') }} FCFA</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #2ecc71; padding: 30px; font-weight: bold;">
                                🎉 Félicitations ! Tous les élèves sont totalement à jour pour cette année scolaire.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection