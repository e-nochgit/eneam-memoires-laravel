<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Espace Bibliothèque / Secrétariat — ENEAM</title>
</head>
<body>
    <h1>Espace Bibliothèque / Secrétariat</h1>
    <p>Bienvenue {{ auth()->user()->name }}</p>

    <h2>Actions</h2>
    <ul>
        <li><a href="{{ route('validations.index') }}">Parcourir les filières et valider / rejeter les mémoires</a></li>
        <li><a href="{{ route('validations.create') }}">Enregistrer un mémoire directement</a></li>
    </ul>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Déconnexion</button>
    </form>
</body>
</html>