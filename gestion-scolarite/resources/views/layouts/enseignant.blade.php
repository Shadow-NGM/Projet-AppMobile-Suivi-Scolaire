<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Espace Enseignant')</title>
    <link rel="stylesheet" href="{{ asset('css/gestionnaire/layout.css') }}">
    @yield('extra-css')
</head>
<body>
<div class="app-container">

    <aside class="app-sidebar">
        <div class="sidebar-brand">Scolarité App</div>

        <ul class="sidebar-menu">
            <li class="sidebar-item {{ Route::is('enseignant.dashboard') ? 'active' : '' }}">
                <a href="{{ route('enseignant.dashboard') }}">📊 Tableau de Bord</a>
            </li>
            <li class="sidebar-item {{ Route::is('notes.*') ? 'active' : '' }}">
                <a href="{{ route('notes.index') }}">📝 Saisie des Notes</a>
            </li>
            <li class="sidebar-item {{ Route::is('absences.*') ? 'active' : '' }}">
                <a href="{{ route('absences.create') }}">🔔 Faire l'Appel</a>
            </li>
        </ul>

        <div class="sidebar-logout">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">🚪 Déconnexion</button>
            </form>
        </div>
    </aside>

    <main class="app-main">
        <header class="app-topbar">
            <div class="user-profile-info">
                Connecté : <strong>{{ Auth::user()->prenom }} {{ Auth::user()->name }}</strong>
                <span style="margin-left:10px;background:#e8f4fd;color:#0288d1;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;">Enseignant</span>
            </div>
        </header>
        <div class="app-content">
            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert-error">{{ session('error') }}</div>
            @endif
            @yield('content')
        </div>
    </main>

</div>
@stack('scripts')
</body>
</html>