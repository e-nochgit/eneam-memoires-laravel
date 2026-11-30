<x-layout title="Espace Encadreur — Mémoires ENEAM">
    <div class="page-header">
        <div>
            <h1>Espace Encadreur</h1>
            <p class="page-subtitle">
                Bienvenue <strong>{{ auth()->user()->name }}</strong>
                @if ($filiere)
                    — Filière rattachée : <span class="badge badge-info">{{ $filiere->code }} - {{ $filiere->nom }}</span>
                @else
                    — <span class="badge badge-danger">Aucune filière rattachée</span>
                @endif
            </p>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card warn">
            <div class="stat-label">À traiter dans ma filière</div>
            <div class="stat-value">{{ $stats['a_traiter_filiere'] }}</div>
        </div>
        <div class="stat-card accent">
            <div class="stat-label">Mémoires validés (filière)</div>
            <div class="stat-value">{{ $stats['valides_filiere'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total mémoires (filière)</div>
            <div class="stat-value">{{ $stats['total_filiere'] }}</div>
        </div>
        <div class="stat-card accent">
            <div class="stat-label">Mes étudiants encadrés</div>
            <div class="stat-value">{{ $stats['mes_encadres'] }}</div>
        </div>
    </div>

    <div class="actions-grid">
        <div class="action-card">
            <div>
                <h2>Mémoires de ma filière</h2>
                <p>Consultez, vérifiez, validez ou rejetez uniquement les mémoires rattachés à votre filière.</p>
            </div>
            <div>
                <a href="{{ route('encadreur.memoires.index') }}" class="btn">Gérer les mémoires de ma filière</a>
            </div>
        </div>

        <div class="action-card">
            <div>
                <h2>Mes étudiants encadrés</h2>
                <p>Accédez directement aux dossiers des étudiants dont vous êtes le directeur de mémoire.</p>
            </div>
            <div>
                <a href="{{ route('encadreur.memoires.index', ['filtre' => 'mes_etudiants']) }}" class="btn btn-secondary">Voir mes étudiants</a>
            </div>
        </div>

        <div class="action-card">
            <div>
                <h2>Catalogue des anciens mémoires</h2>
                <p>Recherchez et consultez les mémoires validés par filière et mots-clés.</p>
            </div>
            <div>
                <a href="{{ route('encadreur.catalogue') }}" class="btn">Consulter le catalogue</a>
            </div>
        </div>
    </div>
</x-layout>