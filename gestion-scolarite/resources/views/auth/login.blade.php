<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Scolarité Élite</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        /* Intègre ton code CSS ici si tu ne passes pas par un fichier externe */
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-header">
            <h2>Scolarité Élite</h2>
            <p>Connectez-vous à votre espace de gestion</p>
        </div>

        @if ($errors->any())
            <div class="error-messages">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Adresse Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="ex: gestion@ecole.bf" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-submit">Se connecter</button>
        </form>
    </div>

</body>
</html>