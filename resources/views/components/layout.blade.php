<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Mémoires ENEAM' }}</title>
    <style>
        :root {
            --bg: #f4f6f9;
            --surface: #ffffff;
            --surface-alt: #f8fafc;
            --text: #0f172a;
            --muted: #64748b;
            --border: #e2e8f0;
            --primary: #0f3d6e;
            --primary-dark: #09294b;
            --accent: #0d9488;
            --success-bg: #dcfce7;
            --success-text: #166534;
            --warning-bg: #fef3c7;
            --warning-text: #92400e;
            --danger-bg: #fee2e2;
            --danger-text: #991b1b;
            --info-bg: #e0f2fe;
            --info-text: #075985;
            --radius: 10px;
            --shadow: 0 2px 10px rgba(15, 23, 42, 0.05);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Roboto, Arial, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }

        a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        a:hover {
            text-decoration: underline;
        }

        .topbar {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: #ffffff;
            padding: 14px 24px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.12);
        }

        .topbar-inner {
            max-width: 1180px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #ffffff;
        }

        .brand:hover {
            text-decoration: none;
        }

        .brand-badge {
            background: var(--accent);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.8rem;
            padding: 5px 10px;
            border-radius: 6px;
            letter-spacing: 0.5px;
        }

        .brand-title {
            font-size: 1.1rem;
            font-weight: 700;
        }

        .user-box {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.9rem;
        }

        .role-pill {
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.25);
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .container {
            max-width: 1180px;
            margin: 26px auto;
            padding: 0 20px 40px;
        }

        .page-header {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px 24px;
            margin-bottom: 22px;
            box-shadow: var(--shadow);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .page-header h1 {
            margin: 0 0 4px;
            font-size: 1.45rem;
            color: var(--primary-dark);
        }

        .page-subtitle {
            margin: 0;
            color: var(--muted);
            font-size: 0.94rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-left: 4px solid var(--primary);
            border-radius: var(--radius);
            padding: 18px 20px;
            box-shadow: var(--shadow);
        }

        .stat-card.accent {
            border-left-color: var(--accent);
        }

        .stat-card.warn {
            border-left-color: #d97706;
        }

        .stat-label {
            font-size: 0.84rem;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text);
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .action-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 14px;
        }

        .action-card h2, .action-card h3 {
            margin: 0 0 6px;
            font-size: 1.08rem;
            color: var(--primary-dark);
        }

        .action-card p {
            margin: 0;
            color: var(--muted);
            font-size: 0.9rem;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px 22px;
            margin-bottom: 18px;
            box-shadow: var(--shadow);
        }

        .btn {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 7px;
            border: 1px solid transparent;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            background: var(--primary);
            color: #ffffff;
            transition: background 0.15s ease;
        }

        .btn:hover {
            background: var(--primary-dark);
            text-decoration: none;
        }

        .btn-secondary {
            background: var(--surface-alt);
            color: var(--text);
            border-color: var(--border);
        }

        .btn-secondary:hover {
            background: #e2e8f0;
        }

        .btn-success {
            background: #15803d;
            color: #ffffff;
        }

        .btn-success:hover {
            background: #166534;
        }

        .btn-danger {
            background: #b91c1c;
            color: #ffffff;
        }

        .btn-danger:hover {
            background: #991b1b;
        }

        .btn-sm {
            padding: 5px 11px;
            font-size: 0.82rem;
        }

        .alert {
            padding: 12px 16px;
            border-radius: var(--radius);
            margin-bottom: 18px;
            font-size: 0.92rem;
        }

        .alert-success {
            background: var(--success-bg);
            color: var(--success-text);
            border: 1px solid #86efac;
        }

        .alert-error {
            background: var(--danger-bg);
            color: var(--danger-text);
            border: 1px solid #fca5a5;
        }

        .badge {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .badge-info { background: var(--info-bg); color: var(--info-text); }
        .badge-warn { background: var(--warning-bg); color: var(--warning-text); }
        .badge-success { background: var(--success-bg); color: var(--success-text); }
        .badge-danger { background: var(--danger-bg); color: var(--danger-text); }

        table {
            width: 100%;
            border-collapse: collapse;
            background: var(--surface);
        }

        th, td {
            padding: 11px 12px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            font-size: 0.9rem;
            vertical-align: top;
        }

        th {
            background: var(--surface-alt);
            color: var(--primary-dark);
            font-weight: 700;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        select,
        textarea {
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-family: inherit;
            font-size: 0.9rem;
            background: #ffffff;
            color: var(--text);
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
        }

        .toolbar-links {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a href="{{ url('/') }}" class="brand">
                <span class="brand-badge">ENEAM</span>
                <span class="brand-title">Plateforme des Mémoires</span>
            </a>

            @auth
                <div class="user-box">
                    <span>{{ auth()->user()->name }}</span>
                    <span class="role-pill">{{ auth()->user()->role }}</span>
                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm">Déconnexion</button>
                    </form>
                </div>
            @endauth
        </div>
    </header>

    <main class="container">
        @if (session('success'))
            <div class="alert alert-success">
                <strong>{{ session('success') }}</strong>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <ul style="margin: 0; padding-left: 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{ $slot }}
    </main>
</body>
</html>