<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription Étudiant — Mémoires ENEAM</title>
</head>
<body>
    <h1>Inscription Étudiant — ENEAM</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div>
            <label for="matricule">Matricule</label><br>
            <input id="matricule" type="text" name="matricule" value="{{ old('matricule') }}" required>
        </div>
        <br>
        <div>
            <label for="name">Nom complet</label><br>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required>
        </div>
        <br>
        <div>
            <label for="email">E-mail institutionnel (@eneam.uac.bj)</label><br>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>
        </div>
        <br>
        <div>
            <label for="filiere_id">Filière</label><br>
            <select id="filiere_id" name="filiere_id" required>
                <option value="">-- Choisir une filière --</option>
                @foreach ($filieres as $filiere)
                    <option value="{{ $filiere->id }}" @selected(old('filiere_id') == $filiere->id)>
                        {{ $filiere->code }} - {{ $filiere->nom }}
                    </option>
                @endforeach
            </select>
        </div>
        <br>
        <div>
            <label for="password">Mot de passe</label><br>
            <input id="password" type="password" name="password" required>
        </div>
        <br>
        <div>
            <label for="password_confirmation">Confirmer le mot de passe</label><br>
            <input id="password_confirmation" type="password" name="password_confirmation" required>
        </div>
        <br>
        <button type="submit">S'inscrire</button>
    </form>

    <p>Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a></p>
</body>
</html>