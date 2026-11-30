<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Espace Encadreur — Mémoires ENEAM</title>
</head>
<body>
    <h1>Espace Encadreur</h1>
    <p>
        Bienvenue <strong>{{ auth()->user()->name }}</strong>
        @if ($filiere)
            — Filière rattachée : <strong>{{ $filiere->code }} ({{ $filiere->nom }})</strong>
        @else
            — <span style="color: red;">Aucune filière rattachée (contactez l'administrateur)</span>
        @endif
    </p>

    <h2>Aperçu de votre filière</h2>
    <ul>
        <li>Mémoires en attente / en vérification dans ma filière : <strong>{{ $stats['a_traiter_filiere'] }}</strong></li>
        <li>Mémoires validés dans ma filière : <strong>{{ $stats['valides_filiere'] }}</strong></li>
        <li>Total des mémoires de ma filière : <strong>{{ $stats['total_filiere'] }}</strong></li>
        <li>Mémoires dont je suis l'encadreur direct : <strong>{{ $stats['mes_encadres'] }}</strong></li>
    </ul>

    <h2>Mes actions</h2>
    <ul>
        <li><a href="{{ route('encadreur.memoires.index') }}">Consulter et valider les mémoires de ma filière</a></li>
        <li><a href="{{ route('encadreur.memoires.index', ['filtre' => 'mes_etudiants']) }}">Voir uniquement les mémoires de mes étudiants encadrés</a></li>
        <li><a href="{{ route('encadreur.catalogue') }}">Consulter le catalogue des anciens mémoires validés</a></li>
    </ul>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Déconnexion</button>
    </form>
</body>
</html>