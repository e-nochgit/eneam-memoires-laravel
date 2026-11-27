<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MemoireController;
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
    Route::get('/dashboard/etudiant', fn () => view('dashboards.etudiant'))
        ->middleware('role:etudiant')
        ->name('dashboard.etudiant');

    Route::middleware('role:etudiant')->group(function () {
        Route::get('/mes-memoires', [MemoireController::class, 'index'])->name('memoires.index');
        Route::get('/memoires/nouveau', [MemoireController::class, 'create'])->name('memoires.create');
        Route::post('/memoires', [MemoireController::class, 'store'])->name('memoires.store');
    });

    Route::get('/dashboard/encadreur', fn () => view('dashboards.encadreur'))
        ->middleware('role:encadreur')
        ->name('dashboard.encadreur');

    Route::get('/dashboard/validateur', fn () => view('dashboards.validateur'))
        ->middleware('role:validateur')
        ->name('dashboard.validateur');

    Route::get('/dashboard/admin', fn () => view('dashboards.admin'))
        ->middleware('role:admin')
        ->name('dashboard.admin');
});