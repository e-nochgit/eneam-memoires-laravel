<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Catalogue des anciens mémoires — Espace Encadreur</title>
</head>
<body>
    <h1>Catalogue des anciens mémoires validés</h1>
    <p>
        <a href="{{ route('dashboard.encadreur') }}">← Retour au tableau de bord</a> |
        <a href="{{ route('encadreur.memoires.index') }}">Mémoires de ma filière à traiter</a>
    </p>

    <form method="GET" action="{{ route('encadreur.catalogue') }}" style="margin-bottom: 16px;">
        <label for="filiere_id">Filière :</label>
        <select id="filiere_id" name="filiere_id">
            <option value="">Toutes les filières</option>
            @foreach ($filieres as $filiere)
                <option value="{{ $filiere->id }}" @selected($filiereId == $filiere->id)>
                    {{ $filiere->code }} - {{ $filiere->nom }}
                </option>
            @endforeach
        </select>

        <label for="q" style="margin-left: 10px;">Mots-clés / thème :</label>
        <input id="q" type="text" name="q" value="{{ $recherche }}" placeholder="Rechercher un thème, mot-clé..." style="width: 280px;">

        <button type="submit">Rechercher</button>
        @if ($filiereId !== '' || $recherche !== '')
            <a href="{{ route('encadreur.catalogue') }}" style="margin-left: 8px;">Réinitialiser</a>
        @endif
    </form>

    @if ($memoires->isEmpty())
        <p>Aucun ancien mémoire validé trouvé pour ces critères.</p>
    @else
        <p><strong>{{ $memoires->count() }}</strong> mémoire(s) trouvé(s)</p>

        @foreach ($memoires as $memoire)
            <div style="border: 1px solid #ccc; padding: 12px; margin-bottom: 12px;">
                <h3>{{ $memoire->titre }}</h3>
                <p>
                    <strong>Filière :</strong> {{ $memoire->filiere->code ?? '-' }} - {{ $memoire->filiere->nom ?? '' }} |
                    <strong>Année :</strong> {{ $memoire->anneeAcademique->libelle ?? '-' }} |
                    <strong>Encadreur :</strong> {{ $memoire->encadreur->name ?? '-' }}
                </p>
                @if ($memoire->mots_cles)
                    <p><strong>Mots-clés :</strong> {{ $memoire->mots_cles }}</p>
                @endif
                <p>{{ $memoire->resume }}</p>
            </div>
        @endforeach
    @endif
</body>
</html>