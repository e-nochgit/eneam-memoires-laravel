<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => 'Identifiants incorrects.',
                ]);
        }

        $request->session()->regenerate();

        $user = $request->user();
        if (! $user->est_actif) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Votre compte est inactif.',
            ]);
        }

        return $this->redirectByRole($user->role);
    }

    public function showRegister(): View
    {
        $filieres = Filiere::where('est_active', true)->orderBy('nom')->get();

        return view('auth.register', compact('filieres'));
    }

    public function register(Request $request): RedirectResponse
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
            'filiere_id' => ['required', 'exists:filieres,id'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'email.ends_with' => 'Utilisez votre adresse e-mail institutionnelle (@eneam.uac.bj).',
        ]);

        $user = User::create([
            'matricule' => strtoupper(trim($validated['matricule'])),
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
            'role' => 'etudiant',
            'filiere_id' => $validated['filiere_id'],
            'est_actif' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard.etudiant');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function redirectByRole(string $role): RedirectResponse
    {
        return match ($role) {
            'admin' => redirect()->route('dashboard.admin'),
            'validateur' => redirect()->route('dashboard.validateur'),
            'encadreur' => redirect()->route('dashboard.encadreur'),
            default => redirect()->route('dashboard.etudiant'),
        };
    }
}