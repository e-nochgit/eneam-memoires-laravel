<?php

namespace App\Http\Controllers;

use App\Models\AnneeAcademique;
use App\Models\Filiere;
use App\Models\Memoire;
use App\Models\User;
use App\Models\ValidationHistorique;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ValidationController extends Controller
{
    public function index(): View
    {
        $filieres = Filiere::where('est_active', true)
            ->orderBy('id')
            ->withCount([
                'memoires as total_memoires_count',
                'memoires as a_traiter_count' => function ($query) {
                    $query->whereIn('statut', [
                        Memoire::STATUT_SOUMIS,
                        Memoire::STATUT_EN_VERIFICATION,
                    ]);
                },
                'memoires as valides_count' => function ($query) {
                    $query->where('statut', Memoire::STATUT_VALIDE);
                },
            ])
            ->get();

        return view('validations.index', compact('filieres'));
    }

    public function parFiliere(Filiere $filiere): View
    {
        $memoires = Memoire::with([
            'etudiant',
            'encadreur',
            'filiere',
            'anneeAcademique',
            'historiqueValidations.acteur',
        ])
            ->where('filiere_id', $filiere->id)
            ->latest()
            ->get();

        $autresMemoiresFiliere = Memoire::select('id', 'titre', 'statut')
            ->where('filiere_id', $filiere->id)
            ->get();

        $enrichis = $memoires->map(function (Memoire $memoire) use ($autresMemoiresFiliere) {
            $themesSemblables = $autresMemoiresFiliere
                ->filter(function (Memoire $autre) use ($memoire) {
                    if ($autre->id === $memoire->id) {
                        return false;
                    }
                    similar_text(
                        mb_strtolower($memoire->titre),
                        mb_strtolower($autre->titre),
                        $pourcentage
                    );

                    return $pourcentage >= 45;
                })
                ->map(function (Memoire $autre) use ($memoire) {
                    similar_text(
                        mb_strtolower($memoire->titre),
                        mb_strtolower($autre->titre),
                        $pourcentage
                    );

                    return [
                        'titre' => $autre->titre,
                        'statut' => $autre->statut,
                        'similarite' => round($pourcentage, 1),
                    ];
                })
                ->values();

            return [
                'memoire' => $memoire,
                'nombre_pages' => $this->compterPagesPdf($memoire->fichier_pdf),
                'themes_semblables' => $themesSemblables,
            ];
        });

        return view('validations.filiere', compact('filiere', 'enrichis'));
    }

    public function createMemoire(): View
    {
        $filieres = Filiere::where('est_active', true)->orderBy('id')->get();
        $annees = AnneeAcademique::orderByDesc('libelle')->get();
        $encadreurs = User::with('filiere')
            ->where('role', 'encadreur')
            ->where('est_actif', true)
            ->orderBy('name')
            ->get();
        $etudiants = User::where('role', 'etudiant')
            ->where('est_actif', true)
            ->orderBy('name')
            ->get();

        return view('validations.create', compact('filieres', 'annees', 'encadreurs', 'etudiants'));
    }

    public function storeMemoire(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'titre' => ['required', 'string', 'min:10', 'max:255'],
            'resume' => ['required', 'string', 'min:30'],
            'mots_cles' => ['nullable', 'string', 'max:255'],
            'filiere_id' => ['required', 'exists:filieres,id'],
            'encadreur_id' => ['required', 'exists:users,id'],
            'etudiant_id' => ['nullable', 'exists:users,id'],
            'annee_academique_id' => ['required', 'exists:annees_academiques,id'],
            'fichier_pdf' => ['required', 'file', 'mimes:pdf', 'max:20480'],
            'statut_initial' => ['required', 'in:soumis,en_verification,valide'],
            'masquer_vue_publique' => ['nullable', 'boolean'],
            'interdire_telechargement' => ['nullable', 'boolean'],
        ], [
            'fichier_pdf.mimes' => 'Le document doit être exclusivement au format PDF.',
            'fichier_pdf.max' => 'La taille du fichier PDF ne doit pas dépasser 20 Mo.',
        ]);

        $encadreurValide = User::where('id', $validated['encadreur_id'])
            ->where('role', 'encadreur')
            ->where('est_actif', true)
            ->where('filiere_id', $validated['filiere_id'])
            ->exists();

        if (! $encadreurValide) {
            throw ValidationException::withMessages([
                'encadreur_id' => 'L\'encadreur sélectionné ne correspond pas à la filière choisie.',
            ]);
        }

        $fichier = $request->file('fichier_pdf');
        $tailleOctets = $fichier->getSize();
        $cheminPdf = $fichier->store('memoires', 'local');
        $statut = $validated['statut_initial'];
        $estValide = ($statut === Memoire::STATUT_VALIDE);

        DB::transaction(function () use ($request, $validated, $cheminPdf, $tailleOctets, $statut, $estValide) {
            $memoire = Memoire::create([
                'titre' => trim($validated['titre']),
                'resume' => trim($validated['resume']),
                'mots_cles' => $validated['mots_cles'] ? trim($validated['mots_cles']) : null,
                'fichier_pdf' => $cheminPdf,
                'taille_octets' => $tailleOctets,
                'statut' => $statut,
                'acces_restreint' => $request->boolean('masquer_vue_publique'),
                'telechargement_autorise' => ! $request->boolean('interdire_telechargement'),
                'etudiant_id' => $validated['etudiant_id'] ?? $request->user()->id,
                'encadreur_id' => $validated['encadreur_id'],
                'filiere_id' => $validated['filiere_id'],
                'annee_academique_id' => $validated['annee_academique_id'],
                'validateur_id' => $estValide ? $request->user()->id : null,
                'date_validation' => $estValide ? now() : null,
            ]);

            ValidationHistorique::create([
                'memoire_id' => $memoire->id,
                'acteur_id' => $request->user()->id,
                'ancien_statut' => null,
                'nouveau_statut' => $statut,
                'commentaire' => 'Enregistrement direct par le service bibliothèque / secrétariat.',
            ]);
        });

        return redirect()
            ->route('validations.filiere', $validated['filiere_id'])
            ->with('success', 'Le mémoire a bien été enregistré.');
    }

    public function mettreEnVerification(Request $request, Memoire $memoire): RedirectResponse
    {
        $ancienStatut = $memoire->statut;

        DB::transaction(function () use ($request, $memoire, $ancienStatut) {
            $memoire->update([
                'statut' => Memoire::STATUT_EN_VERIFICATION,
            ]);

            ValidationHistorique::create([
                'memoire_id' => $memoire->id,
                'acteur_id' => $request->user()->id,
                'ancien_statut' => $ancienStatut,
                'nouveau_statut' => Memoire::STATUT_EN_VERIFICATION,
                'commentaire' => 'Mémoire pris en charge pour vérification.',
            ]);
        });

        return back()->with('success', 'Le mémoire est passé en vérification.');
    }

    public function valider(Request $request, Memoire $memoire): RedirectResponse
    {
        $validated = $request->validate([
            'commentaire' => ['nullable', 'string', 'max:1000'],
            'masquer_vue_publique' => ['nullable', 'boolean'],
            'interdire_telechargement' => ['nullable', 'boolean'],
        ]);

        $ancienStatut = $memoire->statut;

        DB::transaction(function () use ($request, $memoire, $validated, $ancienStatut) {
            $memoire->update([
                'statut' => Memoire::STATUT_VALIDE,
                'motif_rejet' => null,
                'acces_restreint' => $request->boolean('masquer_vue_publique'),
                'telechargement_autorise' => ! $request->boolean('interdire_telechargement'),
                'validateur_id' => $request->user()->id,
                'date_validation' => now(),
            ]);

            ValidationHistorique::create([
                'memoire_id' => $memoire->id,
                'acteur_id' => $request->user()->id,
                'ancien_statut' => $ancienStatut,
                'nouveau_statut' => Memoire::STATUT_VALIDE,
                'commentaire' => $validated['commentaire'] ?? 'Mémoire validé.',
            ]);
        });

        return back()->with('success', 'Le mémoire a été validé.');
    }

    public function rejeter(Request $request, Memoire $memoire): RedirectResponse
    {
        $validated = $request->validate([
            'motif_rejet' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'motif_rejet.required' => 'Veuillez indiquer un motif de rejet.',
            'motif_rejet.min' => 'Le motif de rejet doit contenir au moins 10 caractères.',
        ]);

        $ancienStatut = $memoire->statut;

        DB::transaction(function () use ($request, $memoire, $validated, $ancienStatut) {
            $memoire->update([
                'statut' => Memoire::STATUT_REJETE,
                'motif_rejet' => trim($validated['motif_rejet']),
                'validateur_id' => $request->user()->id,
                'date_validation' => null,
            ]);

            ValidationHistorique::create([
                'memoire_id' => $memoire->id,
                'acteur_id' => $request->user()->id,
                'ancien_statut' => $ancienStatut,
                'nouveau_statut' => Memoire::STATUT_REJETE,
                'commentaire' => trim($validated['motif_rejet']),
            ]);
        });

        return back()->with('success', 'Le mémoire a été rejeté avec motif.');
    }

    public function toggleVisibilite(Request $request, Memoire $memoire): RedirectResponse
    {
        $nouvelEtatMasque = ! $memoire->acces_restreint;

        $memoire->update([
            'acces_restreint' => $nouvelEtatMasque,
        ]);

        ValidationHistorique::create([
            'memoire_id' => $memoire->id,
            'acteur_id' => $request->user()->id,
            'ancien_statut' => $memoire->statut,
            'nouveau_statut' => $memoire->statut,
            'commentaire' => $nouvelEtatMasque
                ? 'Vue publique masquée pour les étudiants.'
                : 'Vue publique autorisée pour les étudiants.',
        ]);

        return back()->with(
            'success',
            $nouvelEtatMasque
                ? 'La vue de ce mémoire est maintenant masquée aux autres étudiants.'
                : 'La vue de ce mémoire est maintenant visible aux étudiants.'
        );
    }

    public function toggleTelechargement(Request $request, Memoire $memoire): RedirectResponse
    {
        $nouveauTelechargement = ! $memoire->telechargement_autorise;

        $memoire->update([
            'telechargement_autorise' => $nouveauTelechargement,
        ]);

        ValidationHistorique::create([
            'memoire_id' => $memoire->id,
            'acteur_id' => $request->user()->id,
            'ancien_statut' => $memoire->statut,
            'nouveau_statut' => $memoire->statut,
            'commentaire' => $nouveauTelechargement
                ? 'Téléchargement PDF autorisé pour les étudiants.'
                : 'Téléchargement PDF désactivé (consultation en lecture seule uniquement).',
        ]);

        return back()->with(
            'success',
            $nouveauTelechargement
                ? 'Le téléchargement de ce mémoire est maintenant autorisé.'
                : 'Le téléchargement est maintenant désactivé (lecture seule uniquement).'
        );
    }

    private function compterPagesPdf(?string $cheminPdf): ?int
    {
        if (! $cheminPdf || ! Storage::disk('local')->exists($cheminPdf)) {
            return null;
        }

        $contenu = Storage::disk('local')->get($cheminPdf);
        if (! $contenu) {
            return null;
        }

        if (preg_match_all('/\/Type\s*\/Page\b/', $contenu, $matches)) {
            return count($matches[0]);
        }

        return null;
    }
}