<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Models\Memoire;
use App\Models\ValidationHistorique;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EncadreurController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $filiere = $user->filiere;

        $stats = [
            'total_filiere' => 0,
            'a_traiter_filiere' => 0,
            'valides_filiere' => 0,
            'mes_encadres' => 0,
        ];

        if ($filiere) {
            $stats['total_filiere'] = Memoire::where('filiere_id', $filiere->id)->count();
            $stats['a_traiter_filiere'] = Memoire::where('filiere_id', $filiere->id)
                ->whereIn('statut', [Memoire::STATUT_SOUMIS, Memoire::STATUT_EN_VERIFICATION])
                ->count();
            $stats['valides_filiere'] = Memoire::where('filiere_id', $filiere->id)
                ->where('statut', Memoire::STATUT_VALIDE)
                ->count();
            $stats['mes_encadres'] = Memoire::where('filiere_id', $filiere->id)
                ->where('encadreur_id', $user->id)
                ->count();
        }

        return view('dashboards.encadreur', compact('filiere', 'stats'));
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $filiere = $user->filiere;

        if (! $filiere) {
            return view('encadreurs.memoires', [
                'filiere' => null,
                'enrichis' => collect(),
                'filtre' => 'tous',
                'statutFiltre' => '',
            ]);
        }

        $filtre = $request->query('filtre', 'tous'); // 'tous' ou 'mes_etudiants'
        $statutFiltre = $request->query('statut', '');

        $memoires = Memoire::with([
            'etudiant',
            'encadreur',
            'filiere',
            'anneeAcademique',
            'historiqueValidations.acteur',
        ])
            ->where('filiere_id', $filiere->id)
            ->when($filtre === 'mes_etudiants', fn ($q) => $q->where('encadreur_id', $user->id))
            ->when(
                in_array($statutFiltre, [
                    Memoire::STATUT_SOUMIS,
                    Memoire::STATUT_EN_VERIFICATION,
                    Memoire::STATUT_VALIDE,
                    Memoire::STATUT_REJETE,
                ], true),
                fn ($q) => $q->where('statut', $statutFiltre)
            )
            ->latest()
            ->get();

        $enrichis = $memoires->map(function (Memoire $memoire) {
            return [
                'memoire' => $memoire,
                'nombre_pages' => $this->compterPagesPdf($memoire->fichier_pdf),
            ];
        });

        return view('encadreurs.memoires', compact('filiere', 'enrichis', 'filtre', 'statutFiltre'));
    }

    public function catalogue(Request $request): View
    {
        $filieres = Filiere::where('est_active', true)->orderBy('id')->get();
        $filiereId = $request->query('filiere_id', (string) ($request->user()->filiere_id ?? ''));
        $recherche = trim((string) $request->query('q', ''));

        $mots = preg_split('/\s+/u', mb_strtolower($recherche), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $query = Memoire::with(['etudiant', 'encadreur', 'filiere', 'anneeAcademique'])
            ->where('statut', Memoire::STATUT_VALIDE)
            ->where('acces_restreint', false)
            ->where(function ($q) {
                $q->whereNull('date_embargo')
                    ->orWhere('date_embargo', '<=', now()->toDateString());
            })
            ->when($filiereId !== '', fn ($q) => $q->where('filiere_id', $filiereId));

        if (! empty($mots)) {
            $query->where(function ($sub) use ($mots) {
                foreach ($mots as $mot) {
                    $like = '%' . $mot . '%';
                    $sub->orWhere('titre', 'like', $like)
                        ->orWhere('resume', 'like', $like)
                        ->orWhere('mots_cles', 'like', $like);
                }
            });
        }

        $memoires = $query->latest()->get();

        return view('encadreurs.catalogue', compact('memoires', 'filieres', 'filiereId', 'recherche'));
    }

    public function mettreEnVerification(Request $request, Memoire $memoire): RedirectResponse
    {
        $this->verifierAppartenanceFiliere($request, $memoire);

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
                'commentaire' => 'Pris en charge pour vérification par l\'encadreur (' . $request->user()->name . ').',
            ]);
        });

        return back()->with('success', 'Le mémoire est passé en vérification.');
    }

    public function valider(Request $request, Memoire $memoire): RedirectResponse
    {
        $this->verifierAppartenanceFiliere($request, $memoire);

        $validated = $request->validate([
            'commentaire' => ['nullable', 'string', 'max:1000'],
        ]);

        $ancienStatut = $memoire->statut;

        DB::transaction(function () use ($request, $memoire, $validated, $ancienStatut) {
            $memoire->update([
                'statut' => Memoire::STATUT_VALIDE,
                'motif_rejet' => null,
                'validateur_id' => $request->user()->id,
                'date_validation' => now(),
            ]);

            ValidationHistorique::create([
                'memoire_id' => $memoire->id,
                'acteur_id' => $request->user()->id,
                'ancien_statut' => $ancienStatut,
                'nouveau_statut' => Memoire::STATUT_VALIDE,
                'commentaire' => ! empty($validated['commentaire'])
                    ? trim($validated['commentaire'])
                    : 'Mémoire validé par l\'encadreur (' . $request->user()->name . ').',
            ]);
        });

        return back()->with('success', 'Le mémoire a été validé avec succès.');
    }

    public function rejeter(Request $request, Memoire $memoire): RedirectResponse
    {
        $this->verifierAppartenanceFiliere($request, $memoire);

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

    private function verifierAppartenanceFiliere(Request $request, Memoire $memoire): void
    {
        $filiereEncadreur = $request->user()->filiere_id;

        if (! $filiereEncadreur || (int) $memoire->filiere_id !== (int) $filiereEncadreur) {
            abort(403, 'Accès refusé : vous ne pouvez agir que sur les mémoires de votre filière.');
        }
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