<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Espace Encadreur — Mémoires ENEAM</title>
</head>
<body>
    <h1>Espace Encadreur</h1>
    <p>Bienvenue {{ auth()->user()->name }}</p>

    <h2>Suivi pédagogique</h2>
    <ul>
        <li>Mémoires des étudiants encadrés (à venir)</li>
        <li>Consulter le catalogue des mémoires (à venir)</li>
    </ul>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Déconnexion</button>
    </form>
</body>
</html>