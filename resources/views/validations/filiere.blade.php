<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $filiere->code }} — Mémoires à traiter</title>
</head>
<body>
    <h1>{{ $filiere->code }} — {{ $filiere->nom }}</h1>
    <p>
        <a href="{{ route('validations.index') }}">← Toutes les filières</a> |
        <a href="{{ route('validations.create') }}">+ Enregistrer un mémoire</a>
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

    @if ($enrichis->isEmpty())
        <p>Aucun mémoire enregistré dans cette filière pour le moment.</p>
    @else
        @foreach ($enrichis as $item)
            @php
                $memoire = $item['memoire'];
                $nbPages = $item['nombre_pages'];
                $themesSemblables = $item['themes_semblables'];
            @endphp

            <div style="border: 1px solid #ccc; padding: 12px; margin-bottom: 16px;">
                <h3>{{ $memoire->titre }}</h3>
                <p>
                    <strong>Étudiant :</strong> {{ $memoire->etudiant->name ?? '-' }} |
                    <strong>Année :</strong> {{ $memoire->anneeAcademique->libelle ?? '-' }} |
                    <strong>Encadreur :</strong> {{ $memoire->encadreur->name ?? '-' }} |
                    <strong>Pages PDF :</strong> {{ $nbPages ?? 'Non détecté' }}
                </p>
                <p>
                    <strong>Document :</strong>
                    <a href="{{ route('memoires.consulter', $memoire) }}">Consulter le PDF</a> |
                    <a href="{{ route('memoires.telecharger', $memoire) }}">Télécharger le PDF</a>
                </p>
                <p>
                    <strong>Statut :</strong> {{ $memoire->statut }} |
                    <strong>Vue étudiants :</strong> {{ $memoire->acces_restreint ? 'Masquée (non publique)' : 'Visible si validé' }} |
                    <strong>Téléchargement étudiants :</strong> {{ $memoire->telechargement_autorise ? 'Autorisé' : 'Lecture seule (sans téléchargement)' }}
                </p>

                @if ($memoire->motif_rejet)
                    <p style="color: red;"><strong>Motif de rejet :</strong> {{ $memoire->motif_rejet }}</p>
                @endif

                <p><strong>Résumé :</strong> {{ $memoire->resume }}</p>

                <div style="background: #f9f9f9; padding: 8px; margin-bottom: 10px;">
                    <strong>Thèmes semblables dans {{ $filiere->code }} :</strong>
                    @if ($themesSemblables->isEmpty())
                        <span>Aucun thème proche détecté.</span>
                    @else
                        <ul>
                            @foreach ($themesSemblables as $sim)
                                <li>{{ $sim['titre'] }} ({{ $sim['similarite'] }}% de similarité — statut : {{ $sim['statut'] }})</li>
                            @endforeach
                        </ul>
                    @endif
                    <small>(Comparaison avancée du taux de plagiat prévue à la fin du projet.)</small>
                </div>

                <div>
                    <form method="POST" action="{{ route('validations.verifier', $memoire) }}" style="display: inline-block; margin-right: 8px;">
                        @csrf
                        <button type="submit">Passer en vérification</button>
                    </form>

                    <form method="POST" action="{{ route('validations.valider', $memoire) }}" style="display: inline-block; margin-right: 8px;">
                        @csrf
                        <input type="text" name="commentaire" placeholder="Commentaire (optionnel)">
                        <label style="margin-left: 6px;">
                            <input type="checkbox" name="masquer_vue_publique" value="1" @checked($memoire->acces_restreint)>
                            Masquer la vue publique
                        </label>
                        <label style="margin-left: 6px;">
                            <input type="checkbox" name="interdire_telechargement" value="1" @checked(! $memoire->telechargement_autorise)>
                            Lecture seule (sans téléchargement)
                        </label>
                        <button type="submit">Valider</button>
                    </form>
                </div>

                <div style="margin-top: 8px;">
                    <form method="POST" action="{{ route('validations.visibilite', $memoire) }}" style="display: inline-block; margin-right: 8px;">
                        @csrf
                        <button type="submit">
                            {{ $memoire->acces_restreint ? 'Autoriser la vue publique' : 'Empêcher la vue publique' }}
                        </button>
                    </form>

                    <form method="POST" action="{{ route('validations.telechargement', $memoire) }}" style="display: inline-block;">
                        @csrf
                        <button type="submit">
                            {{ $memoire->telechargement_autorise ? 'Passer en lecture seule (bloquer téléchargement)' : 'Autoriser le téléchargement' }}
                        </button>
                    </form>
                </div>

                <form method="POST" action="{{ route('validations.rejeter', $memoire) }}" style="margin-top: 8px;">
                    @csrf
                    <input type="text" name="motif_rejet" placeholder="Motif de rejet obligatoire..." required style="width: 320px;">
                    <button type="submit">Rejeter</button>
                </form>
            </div>
        @endforeach
    @endif
</body>
</html>