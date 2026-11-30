<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration — Mémoires ENEAM</title>
</head>
<body>
    <h1>Administration — Mémoires ENEAM</h1>
    <p>Bienvenue {{ auth()->user()->name }}</p>

    <h2>Aperçu rapide</h2>
    <ul>
        <li>Utilisateurs inscrits : <strong>{{ $stats['total_users'] ?? 0 }}</strong> (Étudiants : {{ $stats['etudiants'] ?? 0 }} | Encadreurs : {{ $stats['encadreurs'] ?? 0 }} | Validateurs : {{ $stats['validateurs'] ?? 0 }})</li>
        <li>Mémoires enregistrés : <strong>{{ $stats['total_memoires'] ?? 0 }}</strong> (Validés : {{ $stats['memoires_valides'] ?? 0 }})</li>
    </ul>

    <h2>Actions</h2>
    <ul>
        <li><a href="{{ route('admin.users.index') }}">Créer et gérer les utilisateurs (rôles, filières, activation)</a></li>
        <li><a href="{{ route('validations.index') }}">Consulter le circuit de validation par filière</a></li>
    </ul>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Déconnexion</button>
    </form>
</body>
</html>