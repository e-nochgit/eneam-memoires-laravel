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
        <li>Déposer un nouveau mémoire (à venir)</li>
        <li>Suivre mes dépôts et motifs de rejet (à venir)</li>
        <li>Consulter le catalogue des mémoires validés (à venir)</li>
    </ul>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Déconnexion</button>
    </form>
</body>
</html>