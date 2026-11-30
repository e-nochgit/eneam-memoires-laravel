@php
    $user = auth()->user();
    $nbDepots = \App\Models\Memoire::where('etudiant_id', $user->id)->count();
    $nbValides = \App\Models\Memoire::where('etudiant_id', $user->id)
        ->where('statut', \App\Models\Memoire::STATUT_VALIDE)
        ->count();
    $nbCatalogue = \App\Models\Memoire::where('statut', \App\Models\Memoire::STATUT_VALIDE)
        ->where('acces_restreint', false)
        ->count();
@endphp

<x-layout title="Espace Étudiant — Mémoires ENEAM">
    <div class="page-header">
        <div>
            <h1>Espace Étudiant</h1>
            <p class="page-subtitle">
                Bienvenue <strong>{{ $user->name }}</strong>
                — Matricule : <strong>{{ $user->matricule ?? 'N/A' }}</strong>
            </p>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Mes dépôts</div>
            <div class="stat-value">{{ $nbDepots }}</div>
        </div>
        <div class="stat-card accent">
            <div class="stat-label">Mes mémoires validés</div>
            <div class="stat-value">{{ $nbValides }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Anciens mémoires publics</div>
            <div class="stat-value">{{ $nbCatalogue }}</div>
        </div>
    </div>

    <div class="actions-grid">
        <div class="action-card">
            <div>
                <h2>Déposer un mémoire</h2>
                <p>Soumettez votre mémoire au format PDF avec détection de doublons et sélection de votre encadreur de filière.</p>
            </div>
            <div>
                <a href="{{ route('memoires.create') }}" class="btn">Nouveau dépôt PDF</a>
            </div>
        </div>

        <div class="action-card">
            <div>
                <h2>Suivi de mes dossiers</h2>
                <p>Consultez l'état d'avancement (en attente de vérification, en vérification, validé ou rejeté avec motif).</p>
            </div>
            <div>
                <a href="{{ route('memoires.index') }}" class="btn btn-secondary">Voir mon suivi</a>
            </div>
        </div>

        <div class="action-card">
            <div>
                <h2>Consulter les anciens mémoires</h2>
                <p>Filtrez par filière et recherchez par mots-clés parmi les mémoires validés et accessibles.</p>
            </div>
            <div>
                <a href="{{ route('memoires.catalogue') }}" class="btn">Parcourir le catalogue</a>
            </div>
        </div>
    </div>
</x-layout>