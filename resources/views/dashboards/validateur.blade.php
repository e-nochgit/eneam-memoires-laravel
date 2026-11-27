<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Espace Validateur — Mémoires ENEAM</title>
</head>
<body>
    <h1>Espace Validateur (Bibliothèque / Commission)</h1>
    <p>Bienvenue {{ auth()->user()->name }}</p>

    <h2>Circuit de validation</h2>
    <ul>
        <li>Mémoires en attente de vérification (à venir)</li>
        <li>Valider ou rejeter avec motif (à venir)</li>
        <li>Gérer les embargos et accès restreints (à venir)</li>
    </ul>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Déconnexion</button>
    </form>
</body>
</html>