@extends('layouts.enseignant')

@section('title', 'Faire l\'Appel')

@section('content')
<div class="appel-card" style="background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); max-width: 900px; margin: 0 auto;">
    <h2 style="color: #333; margin-bottom: 5px;">Faire l'appel quotidien</h2>
    <p style="color: #666; font-size: 14px; margin-bottom: 25px;">Sélectionnez votre classe, spécifiez le moment, puis cochez les élèves absents.</p>

    <form action="{{ route('absences.create') }}" method="GET" style="margin-bottom: 30px; display: flex; gap: 15px; align-items: flex-end;">
        <div style="flex: 1;">
            <label for="ecole_classe_id" style="display: block; font-weight: bold; margin-bottom: 8px; font-size: 14px;">Sélectionner la classe *</label>
            <select name="ecole_classe_id" id="ecole_classe_id" onchange="this.form.submit()" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;" required>
                <option value="">-- Choisir parmi vos classes --</option>
                @foreach($classes as $c)
                    
                    @php
                        $classeId = isset($c->classe) ? $c->classe->id : $c->id;
                        $classeNom = isset($c->classe) ? $c->classe->nom : $c->nom;
                    @endphp
                    <option value="{{ $classeId }}" {{ request('ecole_classe_id') == $classeId ? 'selected' : '' }}>
                        {{ $classeNom }}
                    </option>
                @endforeach
            </select>
        </div>
    </form>

    @if(session('success'))
        <div style="background: #e6f4ea; color: #1e7e34; padding: 15px; border-radius: 4px; margin-bottom: 20px; font-weight: bold;">
            {{ session('success') }}
        </div>
    @endif

    @if($classeSelectionnee)
        <form action="{{ route('absences.store') }}" method="POST" style="border-top: 2px solid #f4f4f4; padding-top: 20px;">
            @csrf
            <input type="hidden" name="ecole_classe_id" value="{{ $classeSelectionnee->id }}">

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px;">
                <h3 style="margin: 0; color: #2c3e50;">Classe : {{ $classeSelectionnee->nom }}</h3>
                
                <div style="display: flex; gap: 15px; align-items: center;">
                    <div>
                        <label for="date_absence" style="font-weight: bold; margin-right: 5px; font-size: 14px;">Date :</label>
                        <input type="date" id="date_absence" name="date_absence" value="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}" required style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                    </div>
                    
                    <div>
                        <label for="periode" style="font-weight: bold; margin-right: 5px; font-size: 14px;">Période :</label>
                        <select id="periode" name="periode" required style="padding: 8px; border: 1px solid #ccc; border-radius: 4px; background-color: #fff; font-weight: 500;">
                            <option value="matin" {{ old('periode') == 'matin' ? 'selected' : '' }}>🌅 Matin</option>
                            <option value="apres_midi" {{ old('periode') == 'apres_midi' ? 'selected' : '' }}>🌇 Après-midi</option>
                        </select>
                    </div>
                </div>
            </div>

            @if($eleves->isEmpty())
                <p style="text-align: center; color: #999; padding: 20px 0;">Aucun élève inscrit dans cette classe.</p>
            @else
                <div style="overflow-x: auto; margin-bottom: 25px;">
                    <table style="width: 100%; border-collapse: collapse; text-align: left;">
                        <thead>
                            <tr style="background: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                                <th style="padding: 12px; color: #495057;">Nom complet de l'élève</th>
                                <th style="padding: 12px; color: #495057; text-align: center; width: 150px;">Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($eleves as $eleve)
                                <tr style="border-bottom: 1px solid #e9ecef;">
                                    <td style="padding: 15px; font-weight: 500; color: #333;">
                                        {{ strtoupper($eleve->nom) }} {{ $eleve->prenom }}
                                    </td>
                                    <td style="padding: 15px; text-align: center;">
                                        <label class="switch-absent" style="position: relative; display: inline-block; width: 110px; height: 34px; cursor: pointer;">
                                            <input type="checkbox" name="absents[]" value="{{ $eleve->id }}" style="opacity: 0; width: 0; height: 0;" class="check-absent-input">
                                            <span class="slider-absent" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background-color: #2ecc71; transition: .3s; border-radius: 34px; display: flex; align-items: center; justify-content: center; color: white; font-size: 11px; font-weight: bold;"></span>
                                        </label>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div style="display: flex; justify-content: flex-end;">
                    <button type="submit" style="background: #34495e; color: #fff; border: none; padding: 12px 30px; border-radius: 4px; font-weight: bold; cursor: pointer;">
                        Enregistrer l'appel
                    </button>
                </div>
            @endif
        </form>
    @endif
</div>

<style>
    .check-absent-input:checked + .slider-absent { background-color: #e74c3c !important; }
    .check-absent-input:checked + .slider-absent::before { content: "ABSENT"; }
    .check-absent-input:not(:checked) + .slider-absent::before { content: "PRÉSENT"; }
</style>
@endsection