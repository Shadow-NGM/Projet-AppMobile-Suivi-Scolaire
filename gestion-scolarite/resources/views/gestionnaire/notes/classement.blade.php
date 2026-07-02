@extends('layouts.gestionnaire')

@section('title', 'Classement - ' . $classe->nom)

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/gestionnaire/classement.css') }}">
@endsection

@section('content')
<div class="classement-container">
    
    {{-- En-tête --}}
    <div class="classement-header">
        <div class="header-left">
            <div class="school-badge">📊 SCOLAIRITÉ ÉLITE</div>
            <h1 class="classement-title">🏆 Classement des élèves</h1>
            <div class="class-info">
                <span class="info-tag classe">{{ $classe->nom }}</span>
                <span class="info-tag trimestre">Trimestre {{ $trimestre }}</span>
                <span class="info-tag annee">{{ $anneeScolaire }}</span>
            </div>
        </div>
        <a href="{{ route('releves.index') }}" class="btn-retour">
            ← Retour aux relevés
        </a>
    </div>

    {{-- Statistiques --}}
    <div class="stats-cards">
        <div class="stat-card">
            <div class="stat-icon">👨‍🎓</div>
            <div class="stat-info">
                <span class="stat-value">{{ count($classement) }}</span>
                <span class="stat-label">Élèves</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">📊</div>
            <div class="stat-info">
                @php
                    $moyennes = array_filter(array_column($classement, 'moyenne'));
                    $moyenneClasse = count($moyennes) > 0 ? round(array_sum($moyennes) / count($moyennes), 2) : 'N/A';
                @endphp
                <span class="stat-value">{{ $moyenneClasse != 'N/A' ? number_format($moyenneClasse, 2) : 'N/A' }}</span>
                <span class="stat-label">Moyenne classe</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🏅</div>
            <div class="stat-info">
                <span class="stat-value">{{ $classement[0]['eleve']->prenom ?? 'N/A' }}</span>
                <span class="stat-label">Major</span>
            </div>
        </div>
    </div>

    {{-- Tableau du classement --}}
    <div class="classement-table-wrapper">
        <table class="classement-table">
            <thead>
                <tr>
                    <th class="col-rang">🎖️ Rang</th>
                    <th class="col-eleve">👨‍🎓 Élève</th>
                    <th class="col-moyenne">📈 Moyenne / 10</th>
                    <th class="col-mention">⭐ Mention</th>
                </tr>
            </thead>
            <tbody>
                @forelse($classement as $item)
                    @php
                        $moy = $item['moyenne'];
                        $rang = $item['rang'];
                        
                        if ($moy === null) {
                            $mention = 'Non noté';
                            $mentionClass = 'mention-none';
                        } elseif ($moy >= 9) {
                            $mention = 'Excellent';
                            $mentionClass = 'mention-excellent';
                        } elseif ($moy >= 8) {
                            $mention = 'Très Bien';
                            $mentionClass = 'mention-tb';
                        } elseif ($moy >= 7) {
                            $mention = 'Bien';
                            $mentionClass = 'mention-bien';
                        } elseif ($moy >= 6) {
                            $mention = 'Assez Bien';
                            $mentionClass = 'mention-ab';
                        } elseif ($moy >= 5) {
                            $mention = 'Passable';
                            $mentionClass = 'mention-passable';
                        } else {
                            $mention = 'Insuffisant';
                            $mentionClass = 'mention-insuffisant';
                        }
                        
                        $rowClass = '';
                        $rangIcon = '';
                        if ($rang == 1) {
                            $rowClass = 'row-gold';
                            $rangIcon = '🥇';
                        } elseif ($rang == 2) {
                            $rowClass = 'row-silver';
                            $rangIcon = '🥈';
                        } elseif ($rang == 3) {
                            $rowClass = 'row-bronze';
                            $rangIcon = '🥉';
                        } else {
                            $rangIcon = $rang;
                        }
                    @endphp
                    <tr class="{{ $rowClass }}">
                        <td class="col-rang">
                            <span class="rang-badge">{{ $rangIcon }}</span>
                        </td>
                        <td class="col-eleve">
                            <div class="eleve-avatar">
                                <span class="avatar-initial">{{ substr($item['eleve']->prenom, 0, 1) }}{{ substr($item['eleve']->nom, 0, 1) }}</span>
                                <div class="eleve-info">
                                    <strong>{{ $item['eleve']->nom }}</strong>
                                    <span>{{ $item['eleve']->prenom }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="col-moyenne">
                            @if($moy !== null)
                                <span class="moyenne-badge">{{ number_format($moy, 2) }} / 10</span>
                            @else
                                <span class="non-note">—</span>
                            @endif
                        </td>
                        <td class="col-mention">
                            <span class="mention-badge {{ $mentionClass }}">{{ $mention }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty-row">
                            <span>📭 Aucun élève dans cette classe</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pied de page --}}
    <div class="classement-footer">
        <div class="footer-left">
            <p>📅 Généré le {{ now()->format('d/m/Y à H:i') }}</p>
        </div>
        <div class="footer-right">
            <button onclick="window.print()" class="btn-imprimer">🖨️ Imprimer</button>
        </div>
    </div>
</div>
@endsection