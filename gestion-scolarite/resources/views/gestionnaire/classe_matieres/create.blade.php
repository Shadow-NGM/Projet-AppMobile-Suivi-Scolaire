@extends('layouts.gestionnaire')

@section('title', 'Programme d\'une Classe')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/gestionnaire/classe_matiere.css') }}">
@endsection

@section('content')
<div class="cm-card">
    <h2 class="cm-title">Configurer le programme d'une classe</h2>
    <p class="cm-subtitle">
        Cochez les matières, définissez le coefficient et le barème pour chaque matière.
    </p>

    @if(session('error'))
        <div style="background:#fde8e8;color:#c53030;padding:12px;border-radius:6px;margin-bottom:20px;font-size:14px;border:1px solid #f8b4b4;">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('classe_matieres.store') }}" method="POST">
        @csrf

        <div class="cm-group">
            <label for="ecole_classe_id">Classe concernée *</label>
            <select name="ecole_classe_id" id="ecole_classe_id" class="cm-control" required>
                <option value="">-- Choisir une classe --</option>
                @foreach($classes as $classe)
                    <option value="{{ $classe->id }}" {{ old('ecole_classe_id') == $classe->id ? 'selected' : '' }}>
                        {{ $classe->nom }} ({{ $classe->annee_scolaire }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="cm-group">
            <label for="annee_scolaire">Année scolaire de référence *</label>
            <input type="text" name="annee_scolaire" id="annee_scolaire" class="cm-control" placeholder="ex: 2025-2026" value="{{ old('annee_scolaire', '2025-2026') }}" required>
        </div>

        <div class="cm-section-title">Matières du programme</div>
        <p style="font-size:13px;color:#7f8c8d;margin-bottom:12px;">
            Cochez une matière pour l'inclure, puis définissez son coefficient et son barème maximum.
        </p>

        <table class="matieres-table">
            <thead>
                <tr>
                    <th style="width:40px; text-align: center;">✓</th>
                    <th>Nom de la Matière</th>
                    <th style="width:120px;">Coefficient</th>
                    <th style="width:130px;">Barème Note Max</th>
                </tr>
            </thead>
            <tbody>
                @foreach($matieres as $index => $matiere)
                    <tr>
                        <td style="text-align: center;">
                            <input type="checkbox" name="matieres[{{ $index }}][actif]" value="1" class="matiere-checkbox" data-index="{{ $index }}">
                            <input type="hidden" name="matieres[{{ $index }}][matiere_id]" value="{{ $matiere->id }}">
                        </td>
                        <td><strong>{{ $matiere->nom }}</strong></td>
                        <td>
                            <input type="number" name="matieres[{{ $index }}][coefficient]" value="{{ old("matieres.$index.coefficient", 1) }}" min="1" max="10">
                        </td>
                        <td>
                            <select name="matieres[{{ $index }}][bareme_max]">
                                <option value="10">Sur 10</option>
                                <option value="20" selected>Sur 20</option>
                            </select>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="cm-actions">
            <button type="submit" class="btn-cm-submit">Enregistrer le programme</button>
            <a href="{{ route('classe_matieres.index') }}" class="btn-cm-cancel">Annuler</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.querySelector('form').addEventListener('submit', function() {
        document.querySelectorAll('.matiere-checkbox').forEach(function(checkbox) {
            if (!checkbox.checked) {
                const index = checkbox.dataset.index;
                const row = checkbox.closest('tr');
                row.querySelectorAll('input[type="number"], select').forEach(function(input) {
                    input.disabled = true;
                });
                row.querySelector('input[type="hidden"]').disabled = true;
            }
        });
    });
</script>
@endpush