<x-layout title="Administration — Mémoires ENEAM">
    <div class="page-header">
        <div>
            <h1>Tableau de bord Administration</h1>
            <p class="page-subtitle">Bienvenue <strong>{{ auth()->user()->name }}</strong> — Gestion des comptes, rôles et suivi global</p>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Utilisateurs inscrits</div>
            <div class="stat-value">{{ $stats['total_users'] ?? 0 }}</div>
        </div>
        <div class="stat-card accent">
            <div class="stat-label">Étudiants / Encadreurs</div>
            <div class="stat-value">{{ ($stats['etudiants'] ?? 0) }} / {{ ($stats['encadreurs'] ?? 0) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Validateurs (Bibliothèque)</div>
            <div class="stat-value">{{ $stats['validateurs'] ?? 0 }}</div>
        </div>
        <div class="stat-card accent">
            <div class="stat-label">Mémoires (Total / Validés)</div>
            <div class="stat-value">{{ $stats['total_memoires'] ?? 0 }} / {{ $stats['memoires_valides'] ?? 0 }}</div>
        </div>
    </div>

    <div class="actions-grid">
        <div class="action-card">
            <div>
                <h2>Gestion des utilisateurs</h2>
                <p>Créer des comptes (@eneam.uac.bj), attribuer un rôle ou une filière, et activer ou désactiver des utilisateurs.</p>
            </div>
            <div>
                <a href="{{ route('admin.users.index') }}" class="btn">Gérer les utilisateurs</a>
            </div>
        </div>

        <div class="action-card">
            <div>
                <h2>Circuit de validation</h2>
                <p>Accéder aux filières et superviser le traitement des mémoires.</p>
            </div>
            <div>
                <a href="{{ route('validations.index') }}" class="btn btn-secondary">Voir les filières</a>
            </div>
        </div>
    </div>
</x-layout>