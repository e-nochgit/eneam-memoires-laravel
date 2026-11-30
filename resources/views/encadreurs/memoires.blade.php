<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mémoires de ma filière — Espace Encadreur</title>
</head>
<body>
    <h1>
        Mémoires de ma filière
        @if ($filiere)
            : {{ $filiere->code }} - {{ $filiere->nom }}
        @endif
    </h1>
    <p>
        <a href="{{ route('dashboard.encadreur') }}">← Retour au tableau de bord</a> |
        <a href="{{ route('encadreur.catalogue') }}">Consulter les anciens mémoires</a>
    </p>

    @if (session('success'))
        <p style="color: green;"><strong>{{ session('success') }}</strong></p>
    @endif

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (! $filiere)
        <p style="color: red;">Votre compte n'est rattaché à aucune filière. Veuillez contacter l'administrateur.</p>
    @else
        <form method="GET" action="{{ route('encadreur.memoires.index') }}" style="margin-bottom: 16px;">
            <label for="filtre">Périmètre :</label>
            <select id="filtre" name="filtre">
                <option value="tous" @selected($filtre === 'tous')>Tous les mémoires de {{ $filiere->code }}</option>
                <option value="mes_etudiants" @selected($filtre === 'mes_etudiants')>Uniquement mes étudiants encadrés</option>
            </select>

            <label for="statut" style="margin-left: 10px;">Statut :</label>
            <select id="statut" name="statut">
                <option value="">Tous les statuts</option>
                <option value="soumis" @selected($statutFiltre === 'soumis')>Soumis (en attente)</option>
                <option value="en_verification" @selected($statutFiltre === 'en_verification')>En vérification</option>
                <option value="valide" @selected($statutFiltre === 'valide')>Validés</option>
                <option value="rejete" @selected($statutFiltre === 'rejete')>Rejetés</option>
            </select>

            <button type="submit">Filtrer</button>
        </form>

        @if ($enrichis->isEmpty())
            <p>Aucun mémoire trouvé dans votre filière pour ces critères.</p>
        @else
            @foreach ($enrichis as $item)
                @php
                    $memoire = $item['memoire'];
                    $nbPages = $item['nombre_pages'];
                @endphp

                <div style="border: 1px solid #ccc; padding: 12px; margin-bottom: 16px;">
                    <h3>{{ $memoire->titre }}</h3>
                    <p>
                        <strong>Étudiant :</strong> {{ $memoire->etudiant->name ?? '-' }} |
                        <strong>Encadreur :</strong> {{ $memoire->encadreur->name ?? '-' }}
                        @if ($memoire->encadreur_id === auth()->id())
                            <span><strong>(Votre étudiant)</strong></span>
                        @endif
                        |
                        <strong>Année :</strong> {{ $memoire->anneeAcademique->libelle ?? '-' }} |
                        <strong>Pages PDF :</strong> {{ $nbPages ?? 'Non détecté' }}
                    </p>
                    <p>
                        <strong>Document :</strong>
                        <a href="{{ route('memoires.consulter', $memoire) }}">Consulter le PDF</a> |
                        <a href="{{ route('memoires.telecharger', $memoire) }}">Télécharger le PDF</a>
                    </p>
                    <p><strong>Statut actuel :</strong> {{ $memoire->statut }}</p>

                    @if ($memoire->motif_rejet)
                        <p style="color: red;"><strong>Motif de rejet :</strong> {{ $memoire->motif_rejet }}</p>
                    @endif

                    <p><strong>Résumé :</strong> {{ $memoire->resume }}</p>

                    <div>
                        <form method="POST" action="{{ route('encadreur.memoires.verifier', $memoire) }}" style="display: inline-block; margin-right: 8px;">
                            @csrf
                            <button type="submit">Passer en vérification</button>
                        </form>

                        <form method="POST" action="{{ route('encadreur.memoires.valider', $memoire) }}" style="display: inline-block; margin-right: 8px;">
                            @csrf
                            <input type="text" name="commentaire" placeholder="Avis / commentaire (optionnel)">
                            <button type="submit">Valider ce mémoire</button>
                        </form>
                    </div>

                    <form method="POST" action="{{ route('encadreur.memoires.rejeter', $memoire) }}" style="margin-top: 8px;">
                        @csrf
                        <input type="text" name="motif_rejet" placeholder="Motif de rejet obligatoire..." required style="width: 320px;">
                        <button type="submit">Rejeter</button>
                    </form>
                </div>
            @endforeach
        @endif
    @endif
</body>
</html>