@extends('layouts.gestionnaire')

@section('title', 'Programme des Classes')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/gestionnaire/classe_matiere.css') }}">
@endsection

@section('content')
<div class="card cm-wrapper">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h2>Programme d'Enseignement des Classes</h2>
        <a href="{{ route('classe_matieres.create') }}" class="btn-primary">+ Configurer une classe</a>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div style="background:#fde8e8;color:#c53030;padding:12px;border-radius:6px;margin-bottom:20px;font-size:14px;border:1px solid #f8b4b4;">
            {{ session('error') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>Classe</th>
                    <th>Matière Assignée</th>
                    <th>Coefficient</th>
                    <th>Barème Évaluation</th>
                    <th>Année Scolaire</th>
                    <th style="text-align:center;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($classeMatieres as $cm)
                    <tr>
                        <td><strong>{{ $cm->classe->nom ?? 'N/A' }}</strong></td>
                        <td>{{ $cm->matiere->nom ?? 'N/A' }}</td>
                        <td><span class="badge-coef">Coef. {{ $cm->coefficient }}</span></td>
                        <td><span class="badge-bareme">Sur {{ $cm->bareme_max }}</span></td>
                        <td><code>{{ $cm->annee_scolaire }}</code></td>
                        <td style="text-align:center;">
                            <form action="{{ route('classe_matieres.destroy', $cm->id) }}" method="POST" onsubmit="return confirm('Retirer cette matière du programme de cette classe ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger-sm">Retirer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;color:#777;padding:30px;">
                            Aucune matière n'est encore liée à une classe. Cliquez sur "+ Configurer une classe" pour commencer.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection