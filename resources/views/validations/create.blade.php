<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Enregistrer un mémoire — Bibliothèque ENEAM</title>
</head>
<body>
    <h1>Enregistrer un mémoire (Bibliothèque / Secrétariat)</h1>
    <p><a href="{{ route('validations.index') }}">← Retour aux filières</a></p>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('validations.store') }}" enctype="multipart/form-data">
        @csrf

        <div>
            <label for="titre">Titre du mémoire *</label><br>
            <input id="titre" type="text" name="titre" value="{{ old('titre') }}" style="width: 100%; max-width: 600px;" required>
        </div>
        <br>

        <div>
            <label for="resume">Résumé *</label><br>
            <textarea id="resume" name="resume" rows="4" style="width: 100%; max-width: 600px;" required>{{ old('resume') }}</textarea>
        </div>
        <br>

        <div>
            <label for="mots_cles">Mots-clés</label><br>
            <input id="mots_cles" type="text" name="mots_cles" value="{{ old('mots_cles') }}" style="width: 100%; max-width: 600px;">
        </div>
        <br>

        <div>
            <label for="filiere_id">Filière / Spécialité / DECOGEF *</label><br>
            <select id="filiere_id" name="filiere_id" required>
                <option value="">-- Sélectionner une filière --</option>
                @foreach ($filieres as $filiere)
                    <option value="{{ $filiere->id }}" @selected(old('filiere_id') == $filiere->id)>
                        {{ $filiere->code }} - {{ $filiere->nom }}
                    </option>
                @endforeach
            </select>
        </div>
        <br>

        <div>
            <label for="encadreur_id">Encadreur *</label><br>
            <select id="encadreur_id" name="encadreur_id" required>
                <option value="">-- Sélectionner un encadreur --</option>
                @foreach ($encadreurs as $encadreur)
                    <option value="{{ $encadreur->id }}" data-filiere-id="{{ $encadreur->filiere_id }}" @selected(old('encadreur_id') == $encadreur->id)>
                        {{ $encadreur->name }} ({{ $encadreur->email }})
                    </option>
                @endforeach
            </select>
        </div>
        <br>

        <div>
            <label for="etudiant_id">Étudiant (optionnel)</label><br>
            <select id="etudiant_id" name="etudiant_id">
                <option value="">-- Non précisé --</option>
                @foreach ($etudiants as $etudiant)
                    <option value="{{ $etudiant->id }}" @selected(old('etudiant_id') == $etudiant->id)>
                        {{ $etudiant->name }} ({{ $etudiant->matricule ?? $etudiant->email }})
                    </option>
                @endforeach
            </select>
        </div>
        <br>

        <div>
            <label for="annee_academique_id">Année académique *</label><br>
            <select id="annee_academique_id" name="annee_academique_id" required>
                @foreach ($annees as $annee)
                    <option value="{{ $annee->id }}" @selected(old('annee_academique_id') == $annee->id || (!old('annee_academique_id') && $annee->est_active))>
                        {{ $annee->libelle }}
                    </option>
                @endforeach
            </select>
        </div>
        <br>

        <div>
            <label for="statut_initial">Statut à l'enregistrement *</label><br>
            <select id="statut_initial" name="statut_initial" required>
                <option value="soumis" @selected(old('statut_initial') === 'soumis')>Soumis</option>
                <option value="en_verification" @selected(old('statut_initial') === 'en_verification')>En vérification</option>
                <option value="valide" @selected(old('statut_initial') === 'valide')>Validé (visible aux étudiants si non masqué)</option>
            </select>
        </div>
        <br>

        <div>
            <label>
                <input type="checkbox" name="masquer_vue_publique" value="1" @checked(old('masquer_vue_publique'))>
                Empêcher la vue publique aux étudiants
            </label>
        </div>
        <br>

        <div>
            <label>
                <input type="checkbox" name="interdire_telechargement" value="1" @checked(old('interdire_telechargement'))>
                Lecture seule (visible aux étudiants mais sans possibilité de télécharger)
            </label>
        </div>
        <br>

        <div>
            <label for="fichier_pdf">Fichier PDF *</label><br>
            <input id="fichier_pdf" type="file" name="fichier_pdf" accept="application/pdf" required>
        </div>
        <br>

        <button type="submit">Enregistrer le mémoire</button>
    </form>

    <script>
        (function () {
            const filiereSelect = document.getElementById('filiere_id');
            const encadreurSelect = document.getElementById('encadreur_id');
            const optionsEncadreurs = Array.from(encadreurSelect.querySelectorAll('option[data-filiere-id]'));

            function filtrer() {
                const filiereId = filiereSelect.value;
                optionsEncadreurs.forEach(opt => {
                    const ok = filiereId !== '' && opt.getAttribute('data-filiere-id') === filiereId;
                    opt.hidden = !ok;
                    opt.disabled = !ok;
                });
                if (encadreurSelect.selectedOptions.length && encadreurSelect.selectedOptions[0].disabled) {
                    encadreurSelect.value = '';
                }
            }

            filiereSelect.addEventListener('change', filtrer);
            filtrer();
        })();
    </script>
</body>
</html>