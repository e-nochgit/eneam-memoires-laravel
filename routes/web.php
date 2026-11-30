<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EncadreurController;
use App\Http\Controllers\MemoireController;
use App\Http\Controllers\MemoireDocumentController;
use App\Http\Controllers\ValidationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('dashboard.admin'),
            'validateur' => redirect()->route('dashboard.validateur'),
            'encadreur' => redirect()->route('dashboard.encadreur'),
            default => redirect()->route('dashboard.etudiant'),
        };
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    // Consultation et téléchargement sécurisés des PDF selon les droits
    Route::get('/memoires/{memoire}/consulter', [MemoireDocumentController::class, 'consulter'])->name('memoires.consulter');
    Route::get('/memoires/{memoire}/pdf', [MemoireDocumentController::class, 'fluxPdf'])->name('memoires.pdf');
    Route::get('/memoires/{memoire}/telecharger', [MemoireDocumentController::class, 'telecharger'])->name('memoires.telecharger');

    Route::get('/dashboard/etudiant', fn () => view('dashboards.etudiant'))
        ->middleware('role:etudiant')
        ->name('dashboard.etudiant');

    Route::middleware('role:etudiant')->group(function () {
        Route::get('/mes-memoires', [MemoireController::class, 'index'])->name('memoires.index');
        Route::get('/memoires/nouveau', [MemoireController::class, 'create'])->name('memoires.create');
        Route::post('/memoires', [MemoireController::class, 'store'])->name('memoires.store');
        Route::get('/anciens-memoires', [MemoireController::class, 'catalogue'])->name('memoires.catalogue');
    });

    Route::middleware('role:encadreur')->group(function () {
        Route::get('/dashboard/encadreur', [EncadreurController::class, 'dashboard'])->name('dashboard.encadreur');
        Route::get('/encadreur/memoires', [EncadreurController::class, 'index'])->name('encadreur.memoires.index');
        Route::get('/encadreur/anciens-memoires', [EncadreurController::class, 'catalogue'])->name('encadreur.catalogue');
        Route::post('/encadreur/memoires/{memoire}/verifier', [EncadreurController::class, 'mettreEnVerification'])->name('encadreur.memoires.verifier');
        Route::post('/encadreur/memoires/{memoire}/valider', [EncadreurController::class, 'valider'])->name('encadreur.memoires.valider');
        Route::post('/encadreur/memoires/{memoire}/rejeter', [EncadreurController::class, 'rejeter'])->name('encadreur.memoires.rejeter');
    });

    Route::get('/dashboard/validateur', fn () => view('dashboards.validateur'))
        ->middleware('role:validateur')
        ->name('dashboard.validateur');

    Route::middleware('role:validateur,admin')->group(function () {
        Route::get('/validations', [ValidationController::class, 'index'])->name('validations.index');
        Route::get('/validations/filiere/{filiere}', [ValidationController::class, 'parFiliere'])->name('validations.filiere');
        Route::get('/validations/enregistrer', [ValidationController::class, 'createMemoire'])->name('validations.create');
        Route::post('/validations/enregistrer', [ValidationController::class, 'storeMemoire'])->name('validations.store');
        Route::post('/validations/{memoire}/verifier', [ValidationController::class, 'mettreEnVerification'])->name('validations.verifier');
        Route::post('/validations/{memoire}/valider', [ValidationController::class, 'valider'])->name('validations.valider');
        Route::post('/validations/{memoire}/rejeter', [ValidationController::class, 'rejeter'])->name('validations.rejeter');
        Route::post('/validations/{memoire}/visibilite', [ValidationController::class, 'toggleVisibilite'])->name('validations.visibilite');
        Route::post('/validations/{memoire}/telechargement', [ValidationController::class, 'toggleTelechargement'])->name('validations.telechargement');
    });

    Route::middleware('role:admin')->group(function () {
        Route::get('/dashboard/admin', [AdminUserController::class, 'dashboard'])->name('dashboard.admin');
        Route::get('/admin/utilisateurs', [AdminUserController::class, 'index'])->name('admin.users.index');
        Route::post('/admin/utilisateurs', [AdminUserController::class, 'store'])->name('admin.users.store');
        Route::patch('/admin/utilisateurs/{user}', [AdminUserController::class, 'update'])->name('admin.users.update');
        Route::patch('/admin/utilisateurs/{user}/toggle-actif', [AdminUserController::class, 'toggleActif'])->name('admin.users.toggle-actif');
    });
});