@php
    $nbATraiter = \App\Models\Memoire::whereIn('statut', [
        \App\Models\Memoire::STATUT_SOUMIS,
        \App\Models\Memoire::STATUT_EN_VERIFICATION,
    ])->count();
    $nbValides = \App\Models\Memoire::where('statut', \App\Models\Memoire::STATUT_VALIDE)->count();
    $nbLectureSeule = \App\Models\Memoire::where('statut', \App\Models\Memoire::STATUT_VALIDE)
        ->where('telechargement_autorise', false)
        ->count();
@endphp

<x-layout title="Espace Bibliothèque / Secrétariat — ENEAM">
    <div class="page-header">
        <div>
            <h1>Espace Bibliothèque / Secrétariat</h1>
            <p class="page-subtitle">Bienvenue <strong>{{ auth()->user()->name }}</strong> — Validation par filière, visibilité et droits PDF</p>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card warn">
            <div class="stat-label">Soumis / En vérification</div>
            <div class="stat-value">{{ $nbATraiter }}</div>
        </div>
        <div class="stat-card accent">
            <div class="stat-label">Mémoires validés</div>
            <div class="stat-value">{{ $nbValides }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">En lecture seule (sans téléchargement)</div>
            <div class="stat-value">{{ $nbLectureSeule }}</div>
        </div>
    </div>

    <div class="actions-grid">
        <div class="action-card">
            <div>
                <h2>Validation par filière</h2>
                <p>Choisissez une filière pour voir les mémoires soumis, vérifier le nombre de pages, valider, rejeter ou masquer la vue.</p>
            </div>
            <div>
                <a href="{{ route('validations.index') }}" class="btn">Parcourir les filières</a>
            </div>
        </div>

        <div class="action-card">
            <div>
                <h2>Enregistrer un mémoire</h2>
                <p>Ajoutez directement un mémoire dans le système en définissant son statut, sa visibilité et les droits de téléchargement.</p>
            </div>
            <div>
                <a href="{{ route('validations.create') }}" class="btn btn-success">+ Enregistrer un mémoire</a>
            </div>
        </div>
    </div>
</x-layout>