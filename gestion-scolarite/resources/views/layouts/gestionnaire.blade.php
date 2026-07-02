<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestion Scolaire') - Espace Gestionnaire</title>
    
    <link rel="stylesheet" href="{{ asset('css/gestionnaire/layout.css') }}">
    
    @yield('extra-css')
</head>
<body>

    <div class="app-container">
        
        <aside class="app-sidebar">
            <div class="sidebar-brand">
                Scolarité App
            </div>
            
            <ul class="sidebar-menu">
                <li class="sidebar-item {{ Route::is('gestionnaire.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('gestionnaire.dashboard') }}">📊 Tableau de Bord</a>
                </li>
                
                <li class="sidebar-item {{ Route::is('classes.*') ? 'active' : '' }}">
                    <a href="{{ route('classes.index') }}">🏫 Les Classes</a>
                </li>

                <li class="sidebar-item {{ Route::is('matieres.*') ? 'active' : '' }}">
                    <a href="{{ route('matieres.index') }}">📖 Catalogue Matières</a>
                </li>

                <li class="sidebar-item {{ Route::is('classe_matieres.*') ? 'active' : '' }}">
                    <a href="{{ route('classe_matieres.index') }}">📚 Programme Classes</a>
                </li>
                
                <li class="sidebar-item {{ Route::is('eleves.*') ? 'active' : '' }}">
                    <a href="{{ route('eleves.index') }}">🎒 Registre Élèves</a>
                </li>
                
                <li class="sidebar-item {{ Route::is('enseignants.*') ? 'active' : '' }}">
                    <a href="{{ route('enseignants.index') }}">👨‍🏫 Enseignants</a>
                </li>

                <li class="sidebar-item {{ Route::is('affectations.*') ? 'active' : '' }}">
                    <a href="{{ route('affectations.index') }}">🔗 Affectations</a>
                </li>
                
                <li class="sidebar-item {{ Route::is('paiements.*') ? 'active' : '' }}">
                    <a href="{{ route('paiements.index') }}">💳 Comptabilité / Flux</a>
                </li>

                <li class="sidebar-item {{ Route::is('releves.*') ? 'active' : '' }}">
                    <a href="{{ route('releves.index') }}">📋 Relevés / Bulletins</a>
                </li>

                <li class="sidebar-item {{ Route::is('absences.*') ? 'active' : '' }}">
                    <a href="{{ route('absences.index') }}">❌ Suivi des Absences</a>
                </li>

                <li class="sidebar-item {{ Route::is('annonces.*') ? 'active' : '' }}">
                    <a href="{{ route('annonces.index') }}">📢 Annonces & Diffusions</a>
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
                    Connecté en tant que : <strong>{{ Auth::user()->name ?? 'Gestionnaire' }}</strong>
                </div>
            </header>
            
            <div class="app-content">
                @yield('content')
            </div>
            
        </main>
    </div>

    <!-- C'est ici que s'injecte dynamiquement le code JavaScript de tes vues ! -->
    @stack('scripts')

</body>
</html>