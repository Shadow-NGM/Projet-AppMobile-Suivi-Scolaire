@extends('layouts.gestionnaire')

@section('title', 'Justifier l\'absence')

@section('content')
<div style="max-width: 600px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <h2 style="color: #333; margin-bottom: 5px;">Traitement de l'absence</h2>
    <p style="color: #666; font-size: 14px; margin-bottom: 25px;">Saisissez le motif fourni par les parents pour régulariser la situation.</p>

    <!-- Fiche descriptive rapide de l'absence -->
    <div style="background: #f8f9fa; padding: 15px; border-radius: 6px; margin-bottom: 25px; border-left: 4px solid #34495e;">
        <p style="margin: 5px 0;"><strong>Élève :</strong> {{ strtoupper($absence->eleve->nom) }} {{ $absence->eleve->prenom }}</p>
        <p style="margin: 5px 0;"><strong>Classe :</strong> {{ $absence->eleve->classe->nom }}</p>
        <p style="margin: 5px 0;"><strong>Date constatée :</strong> {{ date('d/m/Y', strtotime($absence->date_absence)) }}</p>
    </div>

    <!-- Formulaire de modification unique -->
    <form action="{{ route('absences.update', $absence->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 20px;">
            <label for="motif" style="display: block; font-weight: bold; margin-bottom: 8px;">Motif de l'absence / Justificatif *</label>
            <input type="text" id="motif" name="motif" class="form-control" value="{{ old('motif', $absence->motif) }}" placeholder="ex: Certificat médical, raison familiale..." required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 30px;">
            <label style="display: block; font-weight: bold; margin-bottom: 8px;">Statut de la justification *</label>
            <div style="display: flex; gap: 20px; margin-top: 10px;">
                <label style="font-weight: normal; cursor: pointer; display: flex; align-items: center; gap: 5px;">
                    <input type="radio" name="justifie" value="1" {{ $absence->justifie ? 'checked' : '' }}> 
                    <span style="color: #1e7e34; font-weight: bold;">Accepter / Justifier</span>
                </label>
                <label style="font-weight: normal; cursor: pointer; display: flex; align-items: center; gap: 5px;">
                    <input type="radio" name="justifie" value="0" {{ !$absence->justifie ? 'checked' : '' }}> 
                    <span style="color: #c5221f; font-weight: bold;">Refuser / Non justifié</span>
                </label>
            </div>
        </div>

        <div style="display: flex; gap: 15px; justify-content: flex-end; border-top: 1px solid #eee; padding-top: 20px;">
            <a href="{{ route('absences.index') }}" style="background: #eee; color: #333; padding: 10px 20px; border-radius: 4px; text-decoration: none; font-weight: bold; font-size: 14px;">Annuler</a>
            <button type="submit" style="background: #2ecc71; color: white; border: none; padding: 10px 25px; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 14px;">Enregistrer les modifications</button>
        </div>
    </form>
</div>
@endsection