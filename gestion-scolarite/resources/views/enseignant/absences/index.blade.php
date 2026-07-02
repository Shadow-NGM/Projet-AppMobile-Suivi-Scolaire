@extends('layouts.gestionnaire')

@section('title', 'Suivi des Absences')

@section('content')
<div style="background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <h2 style="color: #333; margin-bottom: 20px;">Registre Global des Absences</h2>

    @if(session('success'))
        <div style="background: #e6f4ea; color: #1e7e34; padding: 15px; border-radius: 4px; margin-bottom: 20px; font-weight: bold;">
            {{ session('success') }}
        </div>
    @endif

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                    <th style="padding: 12px;">Date</th>
                    <th style="padding: 12px;">Élève</th>
                    <th style="padding: 12px;">Classe</th>
                    <th style="padding: 12px;">Statut</th>
                    <th style="padding: 12px; text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($absences as $ab)
                    <tr style="border-bottom: 1px solid #e9ecef;">
                        <td style="padding: 12px;">{{ date('d/m/Y', strtotime($ab->date_absence)) }}</td>
                        <td style="padding: 12px; font-weight: bold;">{{ strtoupper($ab->eleve->nom) }} {{ $ab->eleve->prenom }}</td>
                        <td style="padding: 12px;">{{ $ab->eleve->classe->nom }}</td>
                        <td style="padding: 12px;">
                            @if($ab->justifie)
                                <span style="background: #e6f4ea; color: #1e7e34; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: bold;">Justifiée</span>
                            @else
                                <span style="background: #fce8e6; color: #c5221f; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: bold;">Non justifiée</span>
                            @endif
                        </td>
                        <td style="padding: 12px; text-align: center;">
                            <a href="{{ route('absences.show', $ab->id) }}" style="background: #3498db; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 13px; font-weight: bold;">
                                Gérer / Justifier
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #999; padding: 30px;">Aucune absence enregistrée pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 20px;">
        {{ $absences->links() }}
    </div>
</div>
@endsection