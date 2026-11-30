<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Filières à vérifier — Bibliothèque ENEAM</title>
</head>
<body>
    <h1>Liste des filières — Validation des mémoires</h1>
    <p>
        <a href="{{ route('dashboard.validateur') }}">← Tableau de bord</a> |
        <a href="{{ route('validations.create') }}">+ Enregistrer un mémoire</a>
    </p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Code</th>
                <th>Filière / Spécialité / DECOGEF</th>
                <th>Soumis / En vérification</th>
                <th>Validés</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($filieres as $filiere)
                <tr>
                    <td><strong>{{ $filiere->code }}</strong></td>
                    <td>{{ $filiere->nom }}</td>
                    <td><strong>{{ $filiere->a_traiter_count }}</strong></td>
                    <td>{{ $filiere->valides_count }}</td>
                    <td>{{ $filiere->total_memoires_count }}</td>
                    <td>
                        <a href="{{ route('validations.filiere', $filiere) }}">Voir les mémoires</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>