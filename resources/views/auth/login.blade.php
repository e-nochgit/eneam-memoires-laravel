<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion — Mémoires ENEAM</title>
</head>
<body>
    <h1>Connexion — Gestion des mémoires ENEAM</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div>
            <label for="email">Adresse e-mail</label><br>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>
        <br>
        <div>
            <label for="password">Mot de passe</label><br>
            <input id="password" type="password" name="password" required>
        </div>
        <br>
        <div>
            <label>
                <input type="checkbox" name="remember"> Se souvenir de moi
            </label>
        </div>
        <br>
        <button type="submit">Se connecter</button>
    </form>

    <p>Pas encore de compte étudiant ? <a href="{{ route('register') }}">Créer un compte</a></p>
</body>
</html>