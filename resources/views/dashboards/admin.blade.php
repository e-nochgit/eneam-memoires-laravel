<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration — Mémoires ENEAM</title>
</head>
<body>
    <h1>Administration ENEAM</h1>
    <p>Bienvenue {{ auth()->user()->name }}</p>

    <h2>Gestion de la plateforme</h2>
    <ul>
        <li>Gérer les utilisateurs et les rôles (à venir)</li>
        <li>Gérer les filières et années académiques (à venir)</li>
        <li>Statistiques globales des mémoires (à venir)</li>
    </ul>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Déconnexion</button>
    </form>
</body>
</html>