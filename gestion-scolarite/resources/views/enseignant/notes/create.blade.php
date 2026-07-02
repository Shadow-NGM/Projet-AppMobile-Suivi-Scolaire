@extends('layouts.enseignant')

@section('title', 'Saisie des notes par élève')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/enseignant/notes.css') }}">
@endsection

@section('content')
<div class="notes-container">

    <div class="notes-header-box">
        <div>
            <h1 class="main-title">📝 Carnet de Notes Individuel</h1>
            <p class="subtitle">
                Élève : <strong>{{ strtoupper($eleve->nom) }} {{ $eleve->prenom }}</strong> | 
                Classe : <strong>{{ $eleve->classe->nom }}</strong>
            </p>
        </div>

        <form action="{{ route('notes.create') }}" method="GET" id="trimestreForm" class="filter-form">
            <input type="hidden" name="eleve_id" value="{{ $eleve->id }}">
            <label for="trimestre" class="filter-label">Période :</label>
            <select name="trimestre" id="trimestre" class="filter-select" onchange="document.getElementById('trimestreForm').submit();">
                <option value="1" {{ $trimestre == 1 ? 'selected' : '' }}>Trimestre 1</option>
                <option value="2" {{ $trimestre == 2 ? 'selected' : '' }}>Trimestre 2</option>
                <option value="3" {{ $trimestre == 3 ? 'selected' : '' }}>Trimestre 3</option>
            </select>
        </form>
    </div>

    @if(session('error'))
        <div class="alert" style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb;">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('notes.store') }}" method="POST" style="background: white; padding: 20px; border: 1px solid var(--border-color); border-radius: 8px;">
        @csrf
        <input type="hidden" name="eleve_id" value="{{ $eleve->id }}">
        <input type="hidden" name="trimestre" value="{{ $trimestre }}">
        <input type="hidden" name="annee_scolaire" value="{{ $annee }}">

        <table class="saisie-table" style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <thead>
                <tr style="background-color: var(--bg-light); border-bottom: 2px solid var(--border-color);">
                    <th style="padding: 12px; text-align: left; color: var(--primary-color);">Matière</th>
                    <th style="padding: 12px; text-align: center; color: var(--primary-color); width: 80px;">Coef</th>
                    <th style="padding: 12px; text-align: center; color: var(--primary-color); width: 180px;">Note attribuée</th>
                    <th style="padding: 12px; text-align: left; color: var(--primary-color);">Appréciation / Observation</th>
                </tr>
            </thead>
            <tbody>
                @forelse($programmeMatieres as $index => $pm)
                    @php
                        // Extraction de la note si elle existe déjà dans le dictionnaire extrait du contrôleur
                        $noteExistante = $notesExistantes->get($pm->id);
                        $valeurNote = $noteExistante ? $noteExistante->note : '';
                        $valeurAppr = $noteExistante ? $noteExistante->appreciation : '';
                    @endphp
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 12px; font-size: 15px;">
                            <strong>{{ $pm->matiere->nom }}</strong>
                            <input type="hidden" name="notes[{{ $index }}][classe_matiere_id]" value="{{ $pm->id }}">
                        </td>
                        
                        <td style="padding: 12px; text-align: center; font-weight: 600; color: var(--text-muted);">
                            {{ $pm->coefficient }}
                        </td>
                        
                        <td style="padding: 12px;">
                            <div style="display: flex; align-items: center; justify-content: center; gap: 6px;">
                                <input type="number" 
                                       step="0.01" 
                                       min="0"
                                       name="notes[{{ $index }}][note]" 
                                       value="{{ old('notes.'.$index.'.note', $valeurNote) }}"
                                       style="width: 75px; padding: 6px; text-align: center; border: 1px solid var(--border-color); border-radius: 4px; font-weight: bold; font-size: 14px; color: var(--primary-color);"
                                       placeholder="--">
                                <span style="font-weight: 600; color: var(--text-muted); font-size: 14px;">/ {{ $pm->bareme_max }}</span>
                            </div>
                        </td>
                        
                        <td style="padding: 12px;">
                            <input type="text" 
                                   name="notes[{{ $index }}][appreciation]" 
                                   value="{{ old('notes.'.$index.'.appreciation', $valeurAppr) }}"
                                   style="width: 100%; padding: 7px; border: 1px solid var(--border-color); border-radius: 4px; font-size: 13px; box-sizing: border-box;"
                                   placeholder="Ex: Très bon trimestre, élève appliqué.">
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="no-data" style="padding: 30px;">
                            Aucune matière n'est configurée pour le programme de cette classe cette année.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid var(--border-color); padding-top: 15px;">
            <a href="{{ route('notes.index') }}" class="btn-secondary-notes" style="background-color: #7f8c8d; text-decoration: none; line-height: 20px; display: inline-block;">
                ❌ Annuler
            </a>
            <button type="submit" class="btn-secondary-notes" style="background-color: var(--success-color);">
                💾 Enregistrer & Valider le Livret
            </button>
        </div>
    </form>
</div>
@endsection