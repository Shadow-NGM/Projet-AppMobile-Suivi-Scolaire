@extends('layouts.gestionnaire')

@section('title', 'Gestion des Annonces')

@section('content')
<div style="background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="color: #333; margin: 0;">Fils des Annonces & Diffusions</h2>
        <a href="{{ route('annonces.create') }}" style="background: #3498db; color: white; padding: 10px 20px; border-radius: 4px; text-decoration: none; font-weight: bold; font-size: 14px;">
            + Créer une annonce
        </a>
    </div>

    @if(session('success'))
        <div style="background: #e6f4ea; color: #1e7e34; padding: 15px; border-radius: 4px; margin-bottom: 20px; font-weight: bold;">
            {{ session('success') }}
        </div>
    @endif

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                    <th style="padding: 12px; width: 150px;">Date</th>
                    <th style="padding: 12px;">Titre</th>
                    <th style="padding: 12px;">Message</th>  <!-- <-- Changé de "Contenu" à "Message" -->
                    <th style="padding: 12px; width: 180px;">Cible</th>
                    <th style="padding: 12px; text-align: center; width: 100px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($annonces as $annonce)
                    <tr style="border-bottom: 1px solid #e9ecef;">
                        <td style="padding: 15px; color: #666;">{{ \Carbon\Carbon::parse($annonce->date_publication)->format('d/m/Y') }}</td>
                        <td style="padding: 15px;">
                            <strong style="color: #2c3e50; display: block; margin-bottom: 4px;">{{ $annonce->titre }}</strong>
                        </td>
                        <td style="padding: 15px;">
                            <span style="color: #666; font-size: 13px;">{{ Str::limit($annonce->message, 80) }}</span>  <!-- <-- 'message' au lieu de 'contenu' -->
                        </td>
                        <td style="padding: 15px;">
                            @if($annonce->type === 'generale')
                                <span style="background: #e8f0fe; color: #1a73e8; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: bold;">Toute l'école</span>
                            @else
                                <span style="background: #fef7e0; color: #b06000; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: bold;">Classe : {{ $annonce->classe->nom ?? 'N/A' }}</span>
                            @endif
                        </td>
                        <td style="padding: 15px; text-align: center;">
                            <form action="{{ route('annonces.destroy', $annonce->id) }}" method="POST" onsubmit="return confirm('Supprimer définitivement cette annonce ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: #e74c3c; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-weight: bold; font-size: 12px;">
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #999; padding: 40px 0;">Aucune annonce publiée pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 20px;">
        {{ $annonces->links() }}
    </div>
</div>
@endsection