<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $memoire->titre }} — Consultation du mémoire</title>
</head>
<body @if (! $peutTelecharger) oncontextmenu="return false;" @endif>
    <h1>{{ $memoire->titre }}</h1>

    <p>
        <a href="javascript:history.back()">← Retour</a>
        @if ($peutTelecharger)
            | <a href="{{ route('memoires.telecharger', $memoire) }}"><strong>Télécharger le PDF</strong></a>
        @else
            | <span style="color: darkorange;"><strong>Mode lecture seule (téléchargement désactivé pour ce mémoire)</strong></span>
        @endif
    </p>

    <div style="border: 1px solid #ccc; padding: 12px; margin-bottom: 16px;">
        <p>
            <strong>Auteur :</strong> {{ $memoire->etudiant->name ?? 'Non précisé' }} |
            <strong>Filière :</strong> {{ $memoire->filiere->code ?? '-' }} - {{ $memoire->filiere->nom ?? '' }} |
            <strong>Année :</strong> {{ $memoire->anneeAcademique->libelle ?? '-' }} |
            <strong>Encadreur :</strong> {{ $memoire->encadreur->name ?? '-' }}
        </p>
        @if ($memoire->mots_cles)
            <p><strong>Mots-clés :</strong> {{ $memoire->mots_cles }}</p>
        @endif
        <p><strong>Résumé :</strong> {{ $memoire->resume }}</p>
    </div>

    <h2>Document PDF</h2>
    @php
        $srcPdf = route('memoires.pdf', $memoire) . ($peutTelecharger ? '' : '#toolbar=0&navpanes=0');
    @endphp

    <iframe
        src="{{ $srcPdf }}"
        width="100%"
        height="750px"
        style="border: 1px solid #999;"
        title="Aperçu du mémoire PDF"
    ></iframe>
</body>
</html>