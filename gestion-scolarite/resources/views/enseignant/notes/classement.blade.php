@extends('layouts.enseignant')

@section('title', 'Classement')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/enseignant/notes.css') }}">
@endsection


@section('content')
<div class="notes-card">

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <div>
            <h2 class="notes-title" style="margin-bottom:4px;">
                Classement — {{ $classe->nom }}
            </h2>
            <p class="notes-subtitle" style="margin:0;">
                Trimestre {{ $trimestre }} — {{ $anneeScolaire }}
            </p>
        </div>
    </div>

    <table class="saisie-table">
        <thead>
            <tr>
                <th style="width:60px;">Rang</th>
                <th>Élève</th>
                <th style="width:150px;text-align:center;">Moyenne / 10</th>
                <th style="width:150px;text-align:center;">Mention</th>
            </tr>
        </thead>
        <tbody>
            @forelse($classement as $item)
            @php
                $moy = $item['moyenne'];
                $rang = $item['rang'];

                if ($moy === null) {
                    $mention = 'Non noté';
                    $color   = '#7f8c8d'; // Gris
                } elseif ($moy >= 8) {
                    $mention = 'Très Bien';
                    $color   = '#1b5e20'; // Vert foncé
                } elseif ($moy >= 7) {
                    $mention = 'Bien';
                    $color   = '#2e7d32'; // Vert
                } elseif ($moy >= 6) {
                    $mention = 'Assez Bien';
                    $color   = '#0288d1'; // Bleu
                } elseif ($moy >= 5) {
                    $mention = 'Passable';
                    $color   = '#e65100'; // Orange
                } else {
                    $mention = 'Insuffisant';
                    $color   = '#c5221f'; // Rouge
                }

                // Les couleurs de fond pour le podium (Or, Argent, Bronze)
                $bgRang = $rang === 1 ? '#fffde7' : ($rang === 2 ? '#f8f9fa' : ($rang === 3 ? '#fff5f5' : 'transparent'));
            @endphp
                <tr style="background:{{ $bgRang }};">
                    <td style="text-align:center;font-weight:700;font-size:16px;">
                        @if($rang === 1) 🥇
                        @elseif($rang === 2) 🥈
                        @elseif($rang === 3) 🥉
                        @else {{ $rang }}
                        @endif
                    </td>
                    <td>
                        <strong>{{ $item['eleve']->nom }}</strong>
                        {{ $item['eleve']->prenom }}
                    </td>
                    <td style="text-align:center;font-weight:700;">
                        @if($moy !== null)
                            {{ number_format($moy, 2) }} / 10
                        @else
                            <span style="color:#aaa;">—</span>
                        @endif
                    </td>
                    <td style="text-align:center;">
                        <span style="background:{{ $moy !== null ? '#f0f0f0' : '#f0f0f0' }};
                                     color:{{ $color }};
                                     padding:3px 10px;border-radius:4px;
                                     font-weight:600;font-size:13px;">
                            {{ $mention }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;color:#aaa;padding:30px;">
                        Aucun élève dans cette classe.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- le bouton retour  -->
    <div>
        <a href="{{ route('notes.index') }}" class="btn-back">🔙 Retour au Dashboard</a>
    </div>
</div>
@endsection