<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — Itelo Events</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,400;0,500;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/itelo-logo.svg') }}">

    <link href="{{ asset('TiyaGolfClub-1.0.0/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('TiyaGolfClub-1.0.0/css/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('TiyaGolfClub-1.0.0/css/templatemo-tiya-golf-club.css') }}" rel="stylesheet">

    <style>
        /* ── Variables ──────────────────────────────────────────── */
        :root {
            --sidebar-w: 260px;
            --sidebar-bg: #3D405B;
            --sidebar-active: rgba(255,255,255,.15);
            --topbar-h: 60px;
        }

        /* ── Reset & base ───────────────────────────────────────── */
        body { font-family: 'DM Sans', sans-serif; background: #f4f6f9; margin: 0; }

        /* ── Sidebar ────────────────────────────────────────────── */
        .db-sidebar {
            position: fixed; top: 0; left: 0; bottom: 0;
            width: var(--sidebar-w); background: var(--sidebar-bg);
            overflow-y: auto; z-index: 1040;
            display: flex; flex-direction: column;
            transition: left .25s ease;
        }
        .db-sidebar-brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,.1);
            flex-shrink: 0;
        }
        .db-sidebar-brand a {
            color: #fff; text-decoration: none; font-size: 1.05rem; font-weight: 700;
            display: flex; align-items: center; gap: .75rem;
        }
        .db-sidebar-brand img {
            width: 48px;
            height: 48px;
            object-fit: contain;
            flex-shrink: 0;
        }
        .db-sidebar-brand .brand-logo-text {
            display: inline-flex;
            flex-direction: column;
            line-height: 1.1;
        }
        .db-sidebar-brand .brand-logo-text .brand-name {
            font-size: 1rem;
            font-weight: 700;
            color: #fff;
        }
        .db-sidebar-brand .brand-logo-text .brand-subtitle {
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: rgba(255,255,255,.75);
            margin-top: .1rem;
        }
        .db-topbar-logo-wrapper {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
        }
        .db-topbar-logo-wrapper .brand-name {
            font-weight: 700;
            color: var(--sidebar-bg);
            margin: 0;
            font-size: 1rem;
        }
        .db-topbar-logo-wrapper .brand-subtitle {
            display: block;
            font-size: .7rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #6c757d;
            line-height: 1;
        }
        .db-sidebar-brand small { display: block; font-size: .68rem; font-weight: 400; opacity: .6; }
        .db-nav { padding: .75rem 0; flex: 1; }
        .db-nav-label {
            font-size: .68rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase;
            color: rgba(255,255,255,.4); padding: .75rem 1.5rem .25rem;
        }
        .db-nav-link {
            display: flex; align-items: center; gap: .75rem;
            padding: .6rem 1.5rem; color: rgba(255,255,255,.72);
            text-decoration: none; font-size: .88rem; transition: all .15s;
            border-left: 3px solid transparent;
        }
        .db-nav-link i { font-size: 1rem; width: 1rem; text-align: center; }
        .db-nav-link:hover { color: #fff; background: rgba(255,255,255,.07); }
        .db-nav-link.active {
            color: #fff; background: var(--sidebar-active);
            border-left-color: #fff;
        }
        .db-sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255,255,255,.1);
            flex-shrink: 0;
        }
        .db-sidebar-footer .user-info {
            font-size: .8rem; color: rgba(255,255,255,.65);
            margin-bottom: .6rem; line-height: 1.4;
        }
        .db-sidebar-footer .user-info strong { color: #fff; display: block; }

        /* ── Main wrapper ───────────────────────────────────────── */
        .db-main {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex; flex-direction: column;
        }

        /* ── Topbar ─────────────────────────────────────────────── */
        .db-topbar {
            background: #fff;
            border-bottom: 1px solid #e8ecf0;
            height: var(--topbar-h);
            padding: 0 1.5rem;
            position: sticky; top: 0; z-index: 500;
            display: flex; align-items: center; justify-content: space-between;
            flex-shrink: 0;
        }
        .db-topbar .breadcrumb { margin: 0; font-size: .83rem; }
        .db-topbar .breadcrumb-item a { color: var(--sidebar-bg); text-decoration: none; }
        .db-topbar-logo {
            width: 32px;
            height: auto;
            display: inline-block;
        }

        /* ── Content ────────────────────────────────────────────── */
        .db-content { padding: 1.75rem 1.5rem; flex: 1; }

        /* ── Mobile ─────────────────────────────────────────────── */
        .db-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,.45); z-index: 1039;
        }
        .db-overlay.show { display: block; }

        @media (max-width: 991.98px) {
            .db-sidebar { left: calc(var(--sidebar-w) * -1); }
            .db-sidebar.show { left: 0; }
            .db-main { margin-left: 0; }
            .db-topbar-title { display: block !important; }
        }
        .db-topbar-title {
            display: none; font-weight: 700; color: var(--sidebar-bg); font-size: .95rem;
        }

        /* ── Cards ──────────────────────────────────────────────── */
        .card {
            border: 0; border-radius: .5rem;
            box-shadow: 0 1px 4px rgba(0,0,0,.08);
        }
        .card-header {
            background: #fff; border-bottom: 1px solid #f0f2f5;
            padding: 1rem 1.25rem; border-radius: .5rem .5rem 0 0 !important;
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-header h4 { margin: 0; font-size: 1rem; font-weight: 600; }
        .card-body { padding: 1.25rem; }
        .card-footer { background: #fff; border-top: 1px solid #f0f2f5; padding: .75rem 1.25rem; }

        /* ── Stat cards ─────────────────────────────────────────── */
        .stat-card {
            border-radius: .5rem; padding: 1.5rem; color: #fff;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0,0,0,.12);
        }
        .stat-card-value { font-size: 2.2rem; font-weight: 700; line-height: 1; }
        .stat-card-label { font-size: .8rem; opacity: .85; margin-top: .2rem; }
        .stat-card-icon { font-size: 2.5rem; opacity: .3; }
        .stat-bg-1 { background: linear-gradient(135deg, #3D405B, #5a5f82); }
        .stat-bg-2 { background: linear-gradient(135deg, #2c7be5, #4e9bff); }
        .stat-bg-3 { background: linear-gradient(135deg, #00b389, #00d6a4); }
        .stat-bg-4 { background: linear-gradient(135deg, #e55a4e, #ff7c6e); }
        .stat-bg-warning { background: linear-gradient(135deg, #f6a623, #ffca5a); }

        /* ── BS4 → BS5 shims ────────────────────────────────────── */
        .badge-primary   { background-color: #0d6efd !important; color: #fff !important; }
        .badge-secondary { background-color: #6c757d !important; color: #fff !important; }
        .badge-success   { background-color: #198754 !important; color: #fff !important; }
        .badge-danger    { background-color: #dc3545 !important; color: #fff !important; }
        .badge-warning   { background-color: #ffc107 !important; color: #000 !important; }
        .badge-info      { background-color: #0dcaf0 !important; color: #000 !important; }
        .badge-light     { background-color: #f8f9fa !important; color: #000 !important; border: 1px solid #dee2e6; }
        .badge-white     { background-color: #fff    !important; color: #000 !important; border: 1px solid #dee2e6; }
        .float-right { float: right !important; }
        .ml-2 { margin-left: .5rem !important; }
        .mr-2 { margin-right: .5rem !important; }
        .card-header-action { margin-left: auto; }
        button.close {
            background: transparent; border: 0; font-size: 1.5rem;
            line-height: 1; opacity: .5; cursor: pointer; float: right; padding: 0;
        }
        button.close:hover { opacity: .75; }
        .section, .section-body, .section-header, .main-content { display: contents; }
        .form-group { margin-bottom: 1rem; }
        .text-right { text-align: right !important; }
        .text-md-right { text-align: right !important; }
        .pr-0 { padding-right: 0 !important; }
        .pt-3 { padding-top: 1rem !important; }
        .pb-3 { padding-bottom: 1rem !important; }
        .pe-3 { padding-right: 1rem !important; }
    </style>
</head>
<body>

{{-- Sidebar --}}
<aside class="db-sidebar" id="dbSidebar">
    <div class="db-sidebar-brand">
        <a href="{{ route('dashboard') }}">
            <img src="{{ asset('images/itelo-logo.svg') }}" alt="Itelo Events">
            <div class="brand-logo-text">
                <span class="brand-name">Itelo</span>
                <span class="brand-subtitle">EVENTS</span>
            </div>
        </a>
    </div>

    <nav class="db-nav">
        <div class="db-nav-label">Menu</div>
        <a href="{{ route('dashboard') }}"
           class="db-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Tableau de bord
        </a>
        <a href="{{ route('dashboard.evenements.index') }}"
           class="db-nav-link {{ request()->routeIs('dashboard.evenements.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-event"></i> Événements
        </a>

        @if(auth()->user()->isAdmin())
        <div class="db-nav-label">Administration</div>
        <a href="{{ route('dashboard.audit-logs.index') }}"
           class="db-nav-link {{ request()->routeIs('dashboard.audit-logs.*') ? 'active' : '' }}">
            <i class="bi bi-shield-check"></i> Logs d'audit
        </a>
        <a href="{{ route('dashboard.sso.index') }}"
           class="db-nav-link {{ request()->routeIs('dashboard.sso.*') ? 'active' : '' }}">
            <i class="bi bi-key"></i> Configuration SSO
        </a>
        @endif

        <div class="db-nav-label">Statistiques</div>
        <a href="{{ route('dashboard.statistics.index') }}"
           class="db-nav-link {{ request()->routeIs('dashboard.statistics.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart"></i> Statistiques
        </a>

        <div class="db-nav-label">Compte</div>
        <a href="{{ route('profile.edit') }}"
           class="db-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i> Mon profil
        </a>
        <a href="{{ route('home') }}" class="db-nav-link" target="_blank">
            <i class="bi bi-house"></i> Voir le site
        </a>
    </nav>

    <div class="db-sidebar-footer">
        <div class="user-info">
            <strong>{{ auth()->user()->personne?->prenom }} {{ auth()->user()->personne?->nom }}</strong>
            {{ auth()->user()->role?->nom_role }}
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-light w-100">
                <i class="bi bi-box-arrow-right me-1"></i> Déconnexion
            </button>
        </form>
    </div>
</aside>

{{-- Mobile overlay --}}
<div class="db-overlay" id="dbOverlay" onclick="closeSidebar()"></div>

{{-- Main --}}
<div class="db-main">

    {{-- Topbar --}}
    <div class="db-topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-light d-lg-none" onclick="openSidebar()">
                <i class="bi bi-list fs-5"></i>
            </button>
            <div class="db-topbar-logo-wrapper d-none d-md-inline-flex">
                <img src="{{ asset('images/itelo-logo.svg') }}" alt="Itelo Events" class="db-topbar-logo">
                <div>
                    <span class="brand-name">Itelo</span>
                    <span class="brand-subtitle">EVENTS</span>
                </div>
            </div>
            <span class="db-topbar-title">Events</span>
            <nav aria-label="breadcrumb" class="d-none d-md-block">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    @yield('breadcrumb')
                </ol>
            </nav>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="text-muted small d-none d-md-inline">
                {{ auth()->user()->personne?->prenom }} {{ auth()->user()->personne?->nom }}
            </span>
            <div class="dropdown">
                <button class="btn btn-sm btn-light rounded-circle p-1 px-2" data-bs-toggle="dropdown">
                    <i class="bi bi-person-fill"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                    <li><span class="dropdown-item-text small text-muted">{{ auth()->user()->email }}</span></li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <a class="dropdown-item" href="{{ route('profile.edit') }}">
                            <i class="bi bi-person me-2"></i>Mon profil
                        </a>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Page content --}}
    <div class="db-content">
        @yield('content')
    </div>

</div>

<script src="{{ asset('TiyaGolfClub-1.0.0/js/jquery.min.js') }}"></script>
<script src="{{ asset('TiyaGolfClub-1.0.0/js/bootstrap.bundle.min.js') }}"></script>
<script>
    function openSidebar() {
        document.getElementById('dbSidebar').classList.add('show');
        document.getElementById('dbOverlay').classList.add('show');
    }
    function closeSidebar() {
        document.getElementById('dbSidebar').classList.remove('show');
        document.getElementById('dbOverlay').classList.remove('show');
    }
    // Shim BS4 data-dismiss → BS5 data-bs-dismiss
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-dismiss]').forEach(function(el) {
            el.setAttribute('data-bs-dismiss', el.getAttribute('data-dismiss'));
        });
    });
</script>
@stack('scripts')
</body>
</html>
