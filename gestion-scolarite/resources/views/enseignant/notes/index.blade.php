@extends('layouts.enseignant')

@section('title', 'Mes Classes & Saisie')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/enseignant/notes.css') }}">
@endsection

@section('content')
<div class="notes-container">
    
    <div class="notes-header-box">
        <div>
            <h1 class="main-title">Espace Évaluation & Notes</h1>
            <p class="subtitle">Année Académique Active : <strong>{{ $anneeScolaireDynamique }}</strong></p>
        </div>
        
        <form action="{{ route('notes.index') }}" method="GET" id="changeAnneeForm" class="filter-form">
            <label for="annee_scolaire" class="filter-label">Changer d'année :</label>
            <select name="annee_scolaire" id="annee_scolaire" class="filter-select" onchange="document.getElementById('changeAnneeForm').submit();">
                @if($anneesDisponibles->isEmpty())
                    <option value="{{ $anneeScolaireDynamique }}">{{ $anneeScolaireDynamique }}</option>
                @else
                    @foreach($anneesDisponibles as $annee)
                        <option value="{{ $annee }}" {{ $annee == $anneeScolaireDynamique ? 'selected' : '' }}>
                            {{ $annee }}
                        </option>
                    @endforeach
                @endif
            </select>
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="classes-grid">
        @forelse($affectations as $aff)
            <div class="class-card">
                <div class="class-card-header">
                    <span class="badge-titulaire {{ $aff->titulaire ? 'is-titulaire' : '' }}">
                        {{ $aff->titulaire ? 'Prof. Principal' : 'Intervenant' }}
                    </span>
                    <h2 class="class-name">Classe : {{ $aff->classe->nom }}</h2>
                </div>

                <div class="class-card-body">
                    <h3 class="section-sub-title">Liste des Élèves (Saisie par Livret)</h3>
                    <ul class="students-list">
                        @forelse($aff->classe->eleves as $eleve)
                            <li class="student-item">
                                <span class="student-name">
                                    <strong>{{ strtoupper($eleve->nom) }}</strong> {{ $eleve->prenom }}
                                </span>
                                <a href="{{ route('notes.create', ['eleve_id' => $eleve->id, 'trimestre' => 1]) }}" class="btn-action-notes">
                                    📝 Saisir / Modifier
                                </a>
                            </li>
                        @empty
                            <li class="no-data">Aucun élève inscrit dans cette classe pour cette année.</li>
                        @endforelse
                    </ul>
                </div>
                
                <div class="class-card-footer">
                    <form action="{{ route('notes.classement') }}" method="GET" class="inline-filter-form">
                        <input type="hidden" name="ecole_classe_id" value="{{ $aff->ecole_classe_id }}">
                        <input type="hidden" name="annee_scolaire" value="{{ $anneeScolaireDynamique }}">
                        
                        <select name="trimestre" class="mini-select" required>
                            <option value="1">Trimestre 1</option>
                            <option value="2">Trimestre 2</option>
                            <option value="3">Trimestre 3</option>
                        </select>
                        <button type="submit" class="btn-secondary-notes">🏆 Classement</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="full-width-alert">
                <p>Aucune affectation de classe trouvée pour l'année {{ $anneeScolaireDynamique }}.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection