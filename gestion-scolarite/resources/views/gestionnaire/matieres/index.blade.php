@extends('layouts.gestionnaire')

@section('extra-css')
    <link rel="stylesheet" href="{{ asset('css/gestionnaire/matieres.css') }}">
@endsection

@section('content')
<div class="container-page">
    <div class="page-header">
        <h2 class="page-title">Catalogue Global des Matières</h2>
        <a href="{{ route('matieres.create') }}" class="btn-action btn-primary">+ Ajouter une Matière</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-container">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Intitulé de la Matière</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($matieres as $mat)
                    <tr>
                        <td class="text-muted">#{{ $mat->id }}</td>
                        <td class="font-bold">{{ $mat->nom }}</td>
                        <td class="text-center actions-cell">
                            <a href="{{ route('matieres.edit', $mat->id) }}" class="btn-edit">Modifier</a>
                            
                            <form action="{{ route('matieres.destroy', $mat->id) }}" method="POST" onsubmit="return confirm('Supprimer cette matière ? Cela la retirera de tous les programmes de classe.');" class="inline-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="table-empty">Le catalogue est vide. Ajoutez des matières pour commencer.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection