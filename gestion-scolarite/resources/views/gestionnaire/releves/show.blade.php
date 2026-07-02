@extends('layouts.gestionnaire')

@section('title', 'Bulletin de Notes')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/gestionnaire/releve.css') }}">
@endsection

@section('content')
<div class="releve-card">

    {{-- Actions --}}
    <div style="margin-bottom:20px;">
        <button onclick="window.print()" class="btn-imprimer">🖨️ Imprimer</button>
        <a href="{{ route('releves.index') }}" class="btn-retour">← Retour</a>
    </div>

    {{-- En-tête du bulletin --}}
    <div class="bulletin-header">
        <div class="bulletin-school">
            <h2>École Primaire</h2>
            <p>Ouagadougou, Burkina Faso</p>
            <p>Année scolaire : {{ $anneeScolaire }}</p>
        </div>
        <div class="bulletin-eleve">
            <h3>{{ $eleve->nom }} {{ $eleve->prenom }}</h3>
            <p>Classe : <strong>{{ $eleve->classe->nom }}</strong></p>
            <p>Trimestre : <strong>{{ $trimestre }}</strong></p>
            @if($eleve->redouble)
                <p style="color:#e74c3c;font-weight:600;">Redoublant</p>
            @endif
        </div>
    </div>

    {{-- Tableau des notes --}}
    <table class="bulletin-table">
        <thead>
            <tr>
                <th>Matière</th>
                <th>Coefficient</th>
                <th>Barème</th>
                <th>Note obtenue</th>
                <th>Appréciation</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lignesReleve as $ligne)
                <tr>
                    <td><strong>{{ $ligne['matiere'] }}</strong></td>
                    <td>{{ $ligne['coefficient'] }}</td>
                    <td>/ {{ $ligne['bareme_max'] }}</td>
                    <td>
                        @if($ligne['note'] !== null)
                            <strong>{{ $ligne['note'] }} / {{ $ligne['bareme_max'] }}</strong>
                        @else
                            <span style="color:#aaa;">—</span>
                        @endif
                    </td>
                    <td>{{ $ligne['appreciation'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Moyenne et rang --}}
    <div class="moyenne-box">
        <div>
            <div style="font-size:13px;color:#7f8c8d;margin-bottom:4px;">Moyenne Générale (sur 10)</div>
            <div class="moy-value">
                @if($moyenneGenerale !== null)
                    {{ number_format($moyenneGenerale, 2) }} / 10
                @else
                    <span style="color:#aaa;font-size:16px;">Notes manquantes</span>
                @endif
            </div>
        </div>
        <div style="text-align:right;">
            <div style="font-size:13px;color:#7f8c8d;margin-bottom:4px;">Classement</div>
            <div class="rang-value">{{ $rang }}ème</div>
        </div>
    </div>

    {{-- Décision --}}
    @if($moyenneGenerale !== null)
        <div style="text-align:center;padding:12px;border-radius:6px;font-weight:700;font-size:15px;
            {{ $moyenneGenerale >= 5 ? 'background:#e8f5e9;color:#2e7d32;' : 'background:#fce8e6;color:#c5221f;' }}">
            @if($moyenneGenerale >= 5)
                ✅ Admis(e) — Passage au trimestre suivant
            @else
                ⚠️ Insuffisant — Effort requis
            @endif
        </div>
    @endif

</div>
@endsection