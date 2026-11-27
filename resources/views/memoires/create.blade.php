<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Déposer un mémoire — ENEAM</title>
</head>
<body>
    <h1>Déposer un mémoire (PDF)</h1>
    <p><a href="{{ route('dashboard.etudiant') }}">← Retour au tableau de bord</a></p>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('doublons_detectes'))
        <div style="border: 1px solid orange; padding: 10px; margin-bottom: 15px;">
            <strong>Attention — Sujet(s) très proche(s) déjà enregistré(s) :</strong>
            <ul>
                @foreach (session('doublons_detectes') as $titreSimilaire)
                    <li>{{ $titreSimilaire }}</li>
                @endforeach
            </ul>
            <p>Si votre mémoire est bien distinct, resélectionnez votre fichier PDF, cochez la case de confirmation ci-dessous et validez.</p>
        </div>
    @endif

    <form method="POST" action="{{ route('memoires.store') }}" enctype="multipart/form-data">
        @csrf

        <div>
            <label for="titre">Titre exact du mémoire *</label><br>
            <input id="titre" type="text" name="titre" value="{{ old('titre') }}" style="width: 100%; max-width: 600px;" required>
        </div>
        <br>

        <div>
            <label for="resume">Résumé *</label><br>
            <textarea id="resume" name="resume" rows="5" style="width: 100%; max-width: 600px;" required>{{ old('resume') }}</textarea>
        </div>
        <br>

        <div>
            <label for="mots_cles">Mots-clés (séparés par des virgules)</label><br>
            <input id="mots_cles" type="text" name="mots_cles" value="{{ old('mots_cles') }}" placeholder="ex: laravel, gestion, archives" style="width: 100%; max-width: 600px;">
        </div>
        <br>

        @php
            $filiereSelectionnee = old('filiere_id');
            $encadreurSelectionne = old('encadreur_id');
        @endphp

        <div>
            <label for="filiere_id">Filière / Spécialité / DECOGEF *</label><br>
            <select id="filiere_id" name="filiere_id" required>
                <option value="">-- Sélectionner une filière --</option>
                @foreach ($filieres as $filiere)
                    <option value="{{ $filiere->id }}" @selected($filiereSelectionnee == $filiere->id)>
                        {{ $filiere->code }} - {{ $filiere->nom }}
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
            <label for="encadreur_id">Directeur de mémoire / Encadreur *</label><br>
            <select id="encadreur_id" name="encadreur_id" required disabled>
                <option value="">-- Choisissez d'abord une filière --</option>
                @foreach ($encadreurs as $encadreur)
                    <option
                        value="{{ $encadreur->id }}"
                        data-filiere-id="{{ $encadreur->filiere_id }}"
                        @selected($encadreurSelectionne == $encadreur->id)
                    >
                        {{ $encadreur->name }} ({{ $encadreur->email }})
                    </option>
                @endforeach
            </select>
        </div>
        <br>

        <div>
            <label for="fichier_pdf">Fichier du mémoire (PDF uniquement, max 20 Mo) *</label><br>
            <input id="fichier_pdf" type="file" name="fichier_pdf" accept="application/pdf" required>
        </div>
        <br>

        @if (session('doublons_detectes'))
            <div>
                <label style="color: darkorange;">
                    <input type="checkbox" name="confirmer_doublon" value="1" required>
                    Je confirme que ce mémoire n'est pas un doublon et je souhaite soumettre le dépôt.
                </label>
            </div>
            <br>
        @endif

        <button type="submit">Soumettre le mémoire</button>
    </form>

    <script>
        (function () {
            const filiereSelect = document.getElementById('filiere_id');
            const encadreurSelect = document.getElementById('encadreur_id');
            const optionsEncadreurs = Array.from(encadreurSelect.querySelectorAll('option[data-filiere-id]'));
            const placeholderOption = encadreurSelect.querySelector('option[value=""]');

            function filtrerEncadreurs(reinitialiserChoix = false) {
                const filiereId = filiereSelect.value;

                if (!filiereId) {
                    encadreurSelect.value = '';
                    encadreurSelect.disabled = true;
                    placeholderOption.textContent = "-- Choisissez d'abord une filière --";
                    optionsEncadreurs.forEach(opt => {
                        opt.hidden = true;
                        opt.disabled = true;
                    });
                    return;
                }

                encadreurSelect.disabled = false;
                placeholderOption.textContent = '-- Sélectionner un encadreur --';

                if (reinitialiserChoix) {
                    encadreurSelect.value = '';
                }

                let nbDisponibles = 0;
                optionsEncadreurs.forEach(opt => {
                    const correspond = opt.getAttribute('data-filiere-id') === filiereId;
                    opt.hidden = !correspond;
                    opt.disabled = !correspond;
                    if (correspond) {
                        nbDisponibles++;
                    }
                });

                if (nbDisponibles === 0) {
                    placeholderOption.textContent = '-- Aucun encadreur pour cette filière --';
                }
            }

            filiereSelect.addEventListener('change', function () {
                filtrerEncadreurs(true);
            });

            filtrerEncadreurs(false);
        })();
    </script>
</body>
</html>