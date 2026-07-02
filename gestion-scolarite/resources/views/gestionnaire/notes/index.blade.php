@extends('layouts.gestionnaire') @section('title', 'Consultation des Notes')

@section('content')
<div style="background: white; padding: 20px; border: 1px solid #e2e8f0; border-radius: 8px; font-family: 'Segoe UI', sans-serif;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e2e8f0; padding-bottom: 15px; margin-bottom: 20px;">
        <div>
            <h2 style="margin: 0; color: #2c3e50;">📊 Carnet de Notes — {{ $classe->nom }}</h2>
            <p style="margin: 5px 0 0 0; color: #7f8c8d;">Année Scolaire : <strong>{{ $anneeScolaire }}</strong></p>
        </div>
        
        <form action="{{ route('gestionnaire.notes.index', $classe->id) }}" method="GET" id="trimestreForm">
            <label for="trimestre" style="font-weight: 600; font-size: 14px;">Période :</label>
            <select name="trimestre" id="trimestre" onchange="document.getElementById('trimestreForm').submit();" style="padding: 6px 12px; border-radius: 4px; border: 1px solid #e2e8f0;">
                <option value="1" {{ $trimestre == 1 ? 'selected' : '' }}>Trimestre 1</option>
                <option value="2" {{ $trimestre == 2 ? 'selected' : '' }}>Trimestre 2</option>
                <option value="3" {{ $trimestre == 3 ? 'selected' : '' }}>Trimestre 3</option>
            </select>
        </form>
    </div>

    <div style="margin-bottom: 20px;">
        <a href="{{ route('gestionnaire.notes.classement', ['ecole_classe_id' => $classe->id, 'trimestre' => $trimestre, 'annee_scolaire' => $anneeScolaire]) }}" style="background: #2ecc71; color: white; text-decoration: none; padding: 8px 15px; border-radius: 4px; font-weight: bold; font-size: 13px;">
            🏆 Voir le Classement du Trimestre {{ $trimestre }}
        </a>
    </div>

    <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
        <thead>
            <tr style="background-color: #f8f9fa; border-bottom: 2px solid #e2e8f0;">
                <th style="padding: 12px; text-align: left;">Nom & Prénom de l'Élève</th>
                @foreach($programmeMatieres as $pm)
                    <th style="padding: 12px; text-align: center; font-size: 13px;">
                        {{ $pm->matiere->nom }} <br>
                        <span style="color: #7f8c8d; font-size: 11px;">(Coef. {{ $pm->coefficient }})</span>
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($eleves as $eleve)
                <tr style="border-bottom: 1px solid #edf2f7;">
                    <td style="padding: 12px; font-weight: 600; color: #2c3e50;">
                        {{ strtoupper($eleve->nom) }} {{ $eleve->prenom }}
                    </td>
                    
                    @foreach($programmeMatieres as $pm)
                        @php
                            // On cherche si l'élève a une note pour cette matière spécifique
                            $eleveNotes = $notes->get($eleve->id);
                            $noteObj = $eleveNotes ? $eleveNotes->where('classe_matiere_id', $pm->id)->first() : null;
                        @endphp
                        <td style="padding: 12px; text-align: center; font-weight: bold;">
                            @if($noteObj)
                                <span style="color: {{ $noteObj->note >= ($pm->bareme_max / 2) ? '#2e7d32' : '#c5221f' }};">
                                    {{ number_format($noteObj->note, 2) }}
                                </span>
                                <span style="font-size: 11px; color: #cbd5e0; font-weight: normal;">/{{ $pm->bareme_max }}</span>
                            @else
                                <span style="color: #cbd5e0; font-weight: normal;">—</span>
                            @endif
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($programmeMatieres) + 1 }}" style="text-align: center; color: #7f8c8d; padding: 30px; font-style: italic;">
                        Aucun élève inscrit dans cette classe.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection