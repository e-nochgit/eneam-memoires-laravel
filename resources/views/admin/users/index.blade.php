<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des utilisateurs — Administration ENEAM</title>
</head>
<body>
    <h1>Gestion des utilisateurs — ENEAM</h1>
    <p><a href="{{ route('dashboard.admin') }}">← Retour au tableau de bord admin</a></p>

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

    <h2>Créer un nouvel utilisateur</h2>
    <form method="POST" action="{{ route('admin.users.store') }}" style="border: 1px solid #ccc; padding: 14px; margin-bottom: 24px; max-width: 700px;">
        @csrf

        <div>
            <label for="matricule">Matricule *</label><br>
            <input id="matricule" type="text" name="matricule" value="{{ old('matricule') }}" placeholder="Ex : ENS-2026-010" required>
        </div>
        <br>

        <div>
            <label for="name">Nom complet *</label><br>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required>
        </div>
        <br>

        <div>
            <label for="email">Adresse e-mail (@eneam.uac.bj) *</label><br>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="prenom.nom@eneam.uac.bj" required>
        </div>
        <br>

        <div>
            <label for="role">Rôle *</label><br>
            <select id="role" name="role" required>
                @foreach ($roles as $roleOption)
                    <option value="{{ $roleOption }}" @selected(old('role', 'etudiant') === $roleOption)>
                        {{ ucfirst($roleOption) }}
                    </option>
                @endforeach
            </select>
        </div>
        <br>

        <div>
            <label for="filiere_id">Filière / Spécialité / DECOGEF (optionnel)</label><br>
            <select id="filiere_id" name="filiere_id">
                <option value="">-- Aucune filière --</option>
                @foreach ($filieres as $filiere)
                    <option value="{{ $filiere->id }}" @selected(old('filiere_id') == $filiere->id)>
                        {{ $filiere->code }} - {{ $filiere->nom }}
                    </option>
                @endforeach
            </select>
        </div>
        <br>

        <div>
            <label for="password">Mot de passe (min. 8 caractères) *</label><br>
            <input id="password" type="password" name="password" required>
        </div>
        <br>

        <div>
            <label for="password_confirmation">Confirmer le mot de passe *</label><br>
            <input id="password_confirmation" type="password" name="password_confirmation" required>
        </div>
        <br>

        <div>
            <label>
                <input type="checkbox" name="est_actif" value="1" @checked(old('est_actif', '1') == '1')>
                Compte actif immédiatement
            </label>
        </div>
        <br>

        <button type="submit">Créer l'utilisateur</button>
    </form>

    <h2>Liste des utilisateurs ({{ $users->count() }})</h2>
    <form method="GET" action="{{ route('admin.users.index') }}" style="margin-bottom: 14px;">
        <input type="text" name="q" value="{{ $recherche }}" placeholder="Rechercher nom, e-mail, matricule...">
        <select name="role">
            <option value="">Tous les rôles</option>
            @foreach ($roles as $roleOption)
                <option value="{{ $roleOption }}" @selected($roleFiltre === $roleOption)>
                    {{ ucfirst($roleOption) }}
                </option>
            @endforeach
        </select>
        <button type="submit">Filtrer</button>
        @if ($recherche !== '' || $roleFiltre !== '')
            <a href="{{ route('admin.users.index') }}" style="margin-left: 8px;">Réinitialiser</a>
        @endif
    </form>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Matricule</th>
                <th>Nom</th>
                <th>E-mail</th>
                <th>État</th>
                <th>Rôle & Filière</th>
                <th>Activation</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $u)
                <tr>
                    <td>{{ $u->matricule ?? '-' }}</td>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>
                        <strong>{{ $u->est_actif ? 'Actif' : 'Inactif' }}</strong>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.users.update', $u) }}">
                            @csrf
                            @method('PATCH')
                            <select name="role">
                                @foreach ($roles as $roleOption)
                                    <option value="{{ $roleOption }}" @selected($u->role === $roleOption)>
                                        {{ ucfirst($roleOption) }}
                                    </option>
                                @endforeach
                            </select>
                            <select name="filiere_id">
                                <option value="">-- Aucune --</option>
                                @foreach ($filieres as $filiere)
                                    <option value="{{ $filiere->id }}" @selected($u->filiere_id == $filiere->id)>
                                        {{ $filiere->code }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit">Enregistrer</button>
                        </form>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.users.toggle-actif', $u) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit">
                                {{ $u->est_actif ? 'Désactiver' : 'Activer' }}
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Aucun utilisateur trouvé.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>