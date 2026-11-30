<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Models\Memoire;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public const ROLES_AUTORISES = [
        'etudiant',
        'encadreur',
        'validateur',
        'admin',
    ];

    public function dashboard(): View
    {
        $stats = [
            'total_users' => User::count(),
            'etudiants' => User::where('role', 'etudiant')->count(),
            'encadreurs' => User::where('role', 'encadreur')->count(),
            'validateurs' => User::where('role', 'validateur')->count(),
            'total_memoires' => Memoire::count(),
            'memoires_valides' => Memoire::where('statut', Memoire::STATUT_VALIDE)->count(),
        ];

        return view('dashboards.admin', compact('stats'));
    }

    public function index(Request $request): View
    {
        $roleFiltre = $request->query('role', '');
        $recherche = trim((string) $request->query('q', ''));
        $filieres = Filiere::where('est_active', true)->orderBy('id')->get();

        $users = User::with('filiere')
            ->when(in_array($roleFiltre, self::ROLES_AUTORISES, true), function ($query) use ($roleFiltre) {
                $query->where('role', $roleFiltre);
            })
            ->when($recherche !== '', function ($query) use ($recherche) {
                $like = '%' . $recherche . '%';
                $query->where(function ($sub) use ($like) {
                    $sub->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('matricule', 'like', $like);
                });
            })
            ->orderByDesc('id')
            ->get();

        return view('admin.users.index', [
            'users' => $users,
            'filieres' => $filieres,
            'roleFiltre' => $roleFiltre,
            'recherche' => $recherche,
            'roles' => self::ROLES_AUTORISES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'matricule' => ['required', 'string', 'max:50', 'unique:users,matricule'],
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
                'ends_with:@eneam.uac.bj',
            ],
            'role' => ['required', Rule::in(self::ROLES_AUTORISES)],
            'filiere_id' => ['nullable', 'exists:filieres,id'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'est_actif' => ['nullable', 'boolean'],
        ], [
            'email.ends_with' => 'L\'adresse e-mail doit se terminer par @eneam.uac.bj.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ]);

        User::create([
            'matricule' => strtoupper(trim($validated['matricule'])),
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'filiere_id' => $validated['filiere_id'] ?? null,
            'est_actif' => $request->has('est_actif') ? $request->boolean('est_actif') : true,
        ]);

        return back()->with('success', 'Utilisateur créé avec succès.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(self::ROLES_AUTORISES)],
            'filiere_id' => ['nullable', 'exists:filieres,id'],
        ]);

        $user->update([
            'role' => $validated['role'],
            'filiere_id' => $validated['filiere_id'] ?? null,
        ]);

        return back()->with('success', 'Rôle et filière mis à jour pour ' . $user->name . '.');
    }

    public function toggleActif(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->id === $user->id) {
            return back()->withErrors([
                'user' => 'Vous ne pouvez pas désactiver votre propre compte administrateur.',
            ]);
        }

        $nouvelEtat = ! $user->est_actif;
        $user->update(['est_actif' => $nouvelEtat]);

        return back()->with(
            'success',
            $nouvelEtat
                ? 'Le compte de ' . $user->name . ' a été activé.'
                : 'Le compte de ' . $user->name . ' a été désactivé.'
        );
    }
}