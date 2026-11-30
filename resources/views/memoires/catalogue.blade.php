<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Consulter les anciens mémoires — ENEAM</title>
</head>
<body>
    <h1>Consulter les anciens mémoires</h1>
    <p><a href="{{ route('dashboard.etudiant') }}">← Retour au tableau de bord</a></p>

    <form method="GET" action="{{ route('memoires.catalogue') }}" style="margin-bottom: 16px;">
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
        <input id="q" type="text" name="q" value="{{ $recherche }}" placeholder="Ex : comptabilité, audit, réseau..." style="width: 280px;">

        <button type="submit">Rechercher</button>
        @if ($filiereId || $recherche !== '')
            <a href="{{ route('memoires.catalogue') }}" style="margin-left: 8px;">Réinitialiser</a>
        @endif
    </form>

    @if ($memoires->isEmpty())
        <p>Aucun ancien mémoire trouvé pour ces critères.</p>
    @else
        <p><strong>{{ $memoires->count() }}</strong> mémoire(s) trouvé(s)</p>

        @foreach ($memoires as $memoire)
            @php
                $peutTelecharger = $memoire->peutEtreTelechargePar(auth()->user());
            @endphp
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

                <p>
                    <a href="{{ route('memoires.consulter', $memoire) }}">Consulter le PDF en ligne</a>
                    @if ($peutTelecharger)
                        | <a href="{{ route('memoires.telecharger', $memoire) }}">Télécharger le PDF</a>
                    @else
                        | <span><em>(Lecture seule — téléchargement non autorisé)</em></span>
                    @endif
                </p>
            </div>
        @endforeach
    @endif
</body>
</html>