<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Espace Étudiant — Mémoires ENEAM</title>
</head>
<body>
    <h1>Espace Étudiant</h1>
    <p>Bienvenue {{ auth()->user()->name }} (Matricule : {{ auth()->user()->matricule ?? 'N/A' }})</p>

    <h2>Mes actions</h2>
    <ul>
        <li><a href="{{ route('memoires.create') }}">Déposer un nouveau mémoire (PDF)</a></li>
        <li><a href="{{ route('memoires.index') }}">Suivre mes dépôts et motifs de rejet</a></li>
        <li><a href="{{ route('memoires.catalogue') }}">Consulter les anciens mémoires</a></li>
    </ul>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Déconnexion</button>
    </form>
</body>
</html>