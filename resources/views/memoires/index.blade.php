<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes mémoires déposés — ENEAM</title>
</head>
<body>
    <h1>Mes mémoires déposés</h1>
    <p>
        <a href="{{ route('dashboard.etudiant') }}">← Tableau de bord</a> |
        <a href="{{ route('memoires.create') }}">+ Déposer un nouveau mémoire</a>
    </p>

    @if (session('success'))
        <p style="color: green;"><strong>{{ session('success') }}</strong></p>
    @endif

    @if ($memoires->isEmpty())
        <p>Vous n'avez encore déposé aucun mémoire.</p>
    @else
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Filière</th>
                    <th>Année</th>
                    <th>Encadreur</th>
                    <th>Statut</th>
                    <th>Motif de rejet</th>
                    <th>Date de dépôt</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($memoires as $memoire)
                    <tr>
                        <td>{{ $memoire->titre }}</td>
                        <td>{{ $memoire->filiere->code ?? '-' }}</td>
                        <td>{{ $memoire->anneeAcademique->libelle ?? '-' }}</td>
                        <td>{{ $memoire->encadreur->name ?? '-' }}</td>
                        <td><strong>{{ $memoire->statut }}</strong></td>
                        <td>{{ $memoire->motif_rejet ?? '-' }}</td>
                        <td>{{ $memoire->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>