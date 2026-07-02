@extends('layouts.gestionnaire')

@section('title', 'Ajouter une Matière')

@section('content')
<div class="card">
    <h2>Ajouter une matière au catalogue</h2>
    <p>Saisissez le nom de la matière générale (ex: Calcul, Dictée, Dessin). Vous pourrez définir ses coefficients et barèmes par classe dans le menu "Affectations".</p>

    @if ($errors->any())
        <div style="background-color: #fde8e8; color: #c53030; padding: 15px; border-radius: 4px; margin-bottom: 20px; border: 1px solid #f8b4b4;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-container">
        <form action="{{ route('matieres.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nom">Nom de la matière</label>
                <input type="text" id="nom" name="nom" class="form-control" placeholder="ex: Calcul, Dictée, Histoire-Géographie..." value="{{ old('nom') }}" required autofocus>
            </div>

            <div style="margin-top: 20px;">
                <button type="submit" class="btn-primary" style="border: none; cursor: pointer;">Enregistrer la matière</button>
                <a href="{{ route('matieres.index') }}" style="margin-left: 10px; color: #777; text-decoration: none;">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection