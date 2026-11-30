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
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MemoireController extends Controller
{
    public function index(Request $request): View
    {
        $memoires = Memoire::with(['encadreur', 'filiere', 'anneeAcademique'])
            ->where('etudiant_id', $request->user()->id)
            ->latest()
            ->get();

        return view('memoires.index', compact('memoires'));
    }

    public function catalogue(Request $request): View
    {
        $filieres = Filiere::where('est_active', true)->orderBy('id')->get();
        $filiereId = $request->query('filiere_id');
        $recherche = trim((string) $request->query('q', ''));

        $mots = preg_split('/\s+/u', mb_strtolower($recherche), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $query = Memoire::with(['etudiant', 'encadreur', 'filiere', 'anneeAcademique'])
            ->where('statut', Memoire::STATUT_VALIDE)
            ->where('acces_restreint', false)
            ->where(function ($q) {
                $q->whereNull('date_embargo')
                    ->orWhere('date_embargo', '<=', now()->toDateString());
            })
            ->when($filiereId, fn ($q) => $q->where('filiere_id', $filiereId));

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

        // Trie les résultats pour placer en tête ceux qui contiennent le plus de mots saisis
        if (! empty($mots)) {
            $memoires = $memoires->sortByDesc(function (Memoire $memoire) use ($mots) {
                $texte = mb_strtolower(
                    ($memoire->titre ?? '') . ' ' .
                    ($memoire->mots_cles ?? '') . ' ' .
                    ($memoire->resume ?? '')
                );

                $score = 0;
                foreach ($mots as $mot) {
                    if (mb_strpos($texte, $mot) !== false) {
                        $score++;
                    }
                }

                return $score;
            })->values();
        }

        return view('memoires.catalogue', compact('memoires', 'filieres', 'filiereId', 'recherche'));
    }

    

    public function create(Request $request): View
    {
        $filieres = Filiere::where('est_active', true)->orderBy('id')->get();
        $annees = AnneeAcademique::orderByDesc('libelle')->get();
        $encadreurs = User::with('filiere')
            ->where('role', 'encadreur')
            ->where('est_actif', true)
            ->orderBy('name')
            ->get();

        return view('memoires.create', compact('filieres', 'annees', 'encadreurs'));
    }

    

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'titre' => ['required', 'string', 'min:10', 'max:255'],
            'resume' => ['required', 'string', 'min:30'],
            'mots_cles' => ['nullable', 'string', 'max:255'],
            'filiere_id' => ['required', 'exists:filieres,id'],
            'encadreur_id' => ['required', 'exists:users,id'],
            'annee_academique_id' => ['required', 'exists:annees_academiques,id'],
            'fichier_pdf' => ['required', 'file', 'mimes:pdf', 'max:20480'],
            'confirmer_doublon' => ['nullable', 'boolean'],
        ], [
            'fichier_pdf.mimes' => 'Le document doit être exclusivement au format PDF.',
            'fichier_pdf.max' => 'La taille du fichier PDF ne doit pas dépasser 20 Mo.',
        ]);

        // Vérifie que l'encadreur appartient bien à la filière sélectionnée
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

        // Détection de doublons sur les titres existants (>= 75% de similarité)
        if (! $request->boolean('confirmer_doublon')) {
            $titreSaisi = mb_strtolower(trim($validated['titre']));
            $similaires = Memoire::select('id', 'titre', 'statut')
                ->get()
                ->filter(function (Memoire $m) use ($titreSaisi) {
                    similar_text($titreSaisi, mb_strtolower($m->titre), $pourcentage);

                    return $pourcentage >= 75;
                });

            if ($similaires->isNotEmpty()) {
                return back()
                    ->withInput($request->except('fichier_pdf'))
                    ->with('doublons_detectes', $similaires->pluck('titre')->all());
            }
        }

        $fichier = $request->file('fichier_pdf');
        $tailleOctets = $fichier->getSize();
        $cheminPdf = $fichier->store('memoires', 'local');

        DB::transaction(function () use ($request, $validated, $cheminPdf, $tailleOctets) {
            $memoire = Memoire::create([
                'titre' => trim($validated['titre']),
                'resume' => trim($validated['resume']),
                'mots_cles' => $validated['mots_cles'] ? trim($validated['mots_cles']) : null,
                'fichier_pdf' => $cheminPdf,
                'taille_octets' => $tailleOctets,
                'statut' => Memoire::STATUT_SOUMIS,
                'etudiant_id' => $request->user()->id,
                'encadreur_id' => $validated['encadreur_id'],
                'filiere_id' => $validated['filiere_id'],
                'annee_academique_id' => $validated['annee_academique_id'],
            ]);

            ValidationHistorique::create([
                'memoire_id' => $memoire->id,
                'acteur_id' => $request->user()->id,
                'ancien_statut' => null,
                'nouveau_statut' => Memoire::STATUT_SOUMIS,
                'commentaire' => 'Dépôt initial du mémoire par l\'étudiant.',
            ]);
        });

        return redirect()
            ->route('memoires.index')
            ->with('success', 'Votre mémoire a été déposé avec succès et transmis pour vérification.');
    }
}