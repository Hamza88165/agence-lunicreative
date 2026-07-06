<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — L'unicreative</title>
    <link rel="icon" href="{{ asset('images/logo/favicon.png') }}">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Bootstrap CSS --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <style>
        :root {
            --rouge:      #E31E24;
            --rouge-h:    #c0181d;
            --sidebar-w:  260px;
            --sidebar-bg: #1C1C1C;
            --topbar-h:   60px;
            --body-bg:    #F4F6F9;
            --card-bg:    #FFFFFF;
            --texte:      #1C1C1C;
            --texte-doux: #6B7280;
            --border:     #E5E7EB;
        }

        * { box-sizing: border-box; }

        body {
            background: var(--body-bg);
            font-family: 'Inter', system-ui, sans-serif;
            color: var(--texte);
            margin: 0;
        }

        /* ── SIDEBAR ── */
        .admin-sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            z-index: 1040;
            transition: transform .3s ease;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar-logo {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,.07);
            display: flex;
            align-items: center;
            gap: .75rem;
            text-decoration: none;
        }

        .sidebar-logo img {
            height: 36px;
            object-fit: contain;
        }

        .sidebar-logo span {
            color: #fff;
            font-weight: 800;
            font-size: 1rem;
            line-height: 1.2;
        }

        .sidebar-logo span em {
            color: var(--rouge);
            font-style: normal;
        }

        .sidebar-section {
            padding: .5rem 1rem .25rem;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: rgba(255,255,255,.28);
            margin-top: .5rem;
        }

        .sidebar-nav { padding: .5rem; flex: 1; }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .6rem .85rem;
            border-radius: 8px;
            color: rgba(255,255,255,.65);
            text-decoration: none;
            font-size: .88rem;
            font-weight: 500;
            transition: background .2s, color .2s;
            position: relative;
            margin-bottom: 2px;
        }

        .sidebar-link i {
            font-size: 1rem;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-link:hover {
            background: rgba(255,255,255,.07);
            color: #fff;
        }

        .sidebar-link.active {
            background: var(--rouge);
            color: #fff;
        }

        .sidebar-link .badge-count {
            margin-left: auto;
            background: var(--rouge);
            color: #fff;
            font-size: .65rem;
            padding: .15rem .45rem;
            border-radius: 10px;
            font-weight: 700;
        }

        .sidebar-link.active .badge-count {
            background: rgba(255,255,255,.25);
        }

        .sidebar-footer {
            padding: 1rem;
            border-top: 1px solid rgba(255,255,255,.07);
        }

        /* ── TOPBAR ── */
        .admin-topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-w);
            right: 0;
            height: var(--topbar-h);
            background: var(--card-bg);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
            z-index: 1030;
        }

        .topbar-title {
            font-size: .95rem;
            font-weight: 700;
            color: var(--texte);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .topbar-icon-btn {
            position: relative;
            width: 36px; height: 36px;
            border-radius: 8px;
            background: var(--body-bg);
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--texte-doux);
            text-decoration: none;
            font-size: 1rem;
            transition: all .2s;
        }

        .topbar-icon-btn:hover {
            background: var(--rouge);
            border-color: var(--rouge);
            color: #fff;
        }

        .topbar-icon-btn .dot {
            position: absolute;
            top: 5px; right: 5px;
            width: 7px; height: 7px;
            background: var(--rouge);
            border-radius: 50%;
            border: 1.5px solid #fff;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: .35rem .75rem;
            border-radius: 8px;
            background: var(--body-bg);
            border: 1px solid var(--border);
            cursor: pointer;
            font-size: .85rem;
            font-weight: 600;
            color: var(--texte);
            text-decoration: none;
        }

        .topbar-avatar {
            width: 30px; height: 30px;
            border-radius: 50%;
            background: var(--rouge);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .8rem;
            font-weight: 800;
            flex-shrink: 0;
        }

        /* ── MAIN CONTENT ── */
        .admin-main {
            margin-left: var(--sidebar-w);
            padding-top: var(--topbar-h);
            min-height: 100vh;
        }

        .admin-content {
            padding: 1.75rem;
        }

        /* ── CARDS ── */
        .admin-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.25rem;
            box-shadow: 0 1px 4px rgba(0,0,0,.05);
        }

        .admin-card-title {
            font-size: .9rem;
            font-weight: 700;
            color: var(--texte);
            margin-bottom: 1rem;
            padding-bottom: .75rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        /* ── STAT CARDS ── */
        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.25rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            box-shadow: 0 1px 4px rgba(0,0,0,.05);
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,.09);
        }

        .stat-icon {
            width: 52px; height: 52px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }

        .stat-icon.rouge  { background: rgba(227,30,36,.1);  color: var(--rouge); }
        .stat-icon.bleu   { background: rgba(59,130,246,.1); color: #3B82F6; }
        .stat-icon.vert   { background: rgba(16,185,129,.1); color: #10B981; }
        .stat-icon.violet { background: rgba(139,92,246,.1); color: #8B5CF6; }
        .stat-icon.orange { background: rgba(245,158,11,.1); color: #F59E0B; }

        .stat-value {
            font-size: 1.6rem;
            font-weight: 800;
            line-height: 1;
            color: var(--texte);
        }

        .stat-label {
            font-size: .8rem;
            color: var(--texte-doux);
            margin-top: .2rem;
        }

        /* ── TABLES ── */
        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table th {
            background: var(--body-bg);
            padding: .75rem 1rem;
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--texte-doux);
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        .admin-table td {
            padding: .85rem 1rem;
            border-bottom: 1px solid var(--border);
            font-size: .88rem;
            color: var(--texte);
            vertical-align: middle;
        }

        .admin-table tr:last-child td { border-bottom: none; }
        .admin-table tr:hover td { background: rgba(0,0,0,.015); }

        /* ── BADGES STATUT ── */
        .badge-statut {
            display: inline-block;
            padding: .25rem .65rem;
            border-radius: 20px;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .03em;
        }

        .badge-nouveau   { background: rgba(59,130,246,.12); color: #2563EB; }
        .badge-en-cours  { background: rgba(245,158,11,.12); color: #D97706; }
        .badge-traite    { background: rgba(16,185,129,.12); color: #059669; }
        .badge-annule    { background: rgba(107,114,128,.12);color: #4B5563; }
        .badge-recu      { background: rgba(59,130,246,.12); color: #2563EB; }
        .badge-en-etude  { background: rgba(245,158,11,.12); color: #D97706; }
        .badge-accepte   { background: rgba(16,185,129,.12); color: #059669; }
        .badge-refuse    { background: rgba(239,68,68,.12);  color: #DC2626; }
        .badge-actif     { background: rgba(16,185,129,.12); color: #059669; }
        .badge-inactif   { background: rgba(107,114,128,.12);color: #4B5563; }

        /* ── BOUTONS ADMIN ── */
        .btn-admin-rouge {
            background: var(--rouge);
            color: #fff;
            border: none;
            padding: .45rem .9rem;
            border-radius: 8px;
            font-size: .85rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            transition: background .2s, transform .15s;
        }

        .btn-admin-rouge:hover {
            background: var(--rouge-h);
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-admin-ghost {
            background: transparent;
            color: var(--texte-doux);
            border: 1px solid var(--border);
            padding: .45rem .9rem;
            border-radius: 8px;
            font-size: .85rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            transition: all .2s;
        }

        .btn-admin-ghost:hover {
            border-color: var(--rouge);
            color: var(--rouge);
        }

        .btn-icon {
            width: 32px; height: 32px;
            border-radius: 7px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .9rem;
            border: 1px solid var(--border);
            background: transparent;
            color: var(--texte-doux);
            cursor: pointer;
            text-decoration: none;
            transition: all .2s;
        }

        .btn-icon:hover          { background: var(--body-bg); color: var(--texte); }
        .btn-icon.edit:hover     { border-color: #3B82F6; color: #3B82F6; }
        .btn-icon.danger:hover   { border-color: #EF4444; color: #EF4444; background: rgba(239,68,68,.05); }
        .btn-icon.view:hover     { border-color: #10B981; color: #10B981; }

        /* ── FORMS ADMIN ── */
        .admin-form-control {
            width: 100%;
            padding: .55rem .85rem;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            font-size: .88rem;
            color: var(--texte);
            background: #fff;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
        }

        .admin-form-control:focus {
            border-color: var(--rouge);
            box-shadow: 0 0 0 3px rgba(227,30,36,.08);
        }

        label.admin-label {
            display: block;
            font-size: .8rem;
            font-weight: 700;
            color: var(--texte);
            margin-bottom: .4rem;
        }

        /* ── PAGE HEADER ── */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .page-header h1 {
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--texte);
            margin: 0;
        }

        .page-header .breadcrumb-admin {
            font-size: .8rem;
            color: var(--texte-doux);
            margin: .2rem 0 0;
        }

        .page-header .breadcrumb-admin a {
            color: var(--rouge);
            text-decoration: none;
        }

        /* ── ALERTS ── */
        .alert-admin {
            padding: .85rem 1rem;
            border-radius: 8px;
            font-size: .88rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: .6rem;
        }

        .alert-success { background: rgba(16,185,129,.1); color: #065F46; border-left: 3px solid #10B981; }
        .alert-error   { background: rgba(239,68,68,.1);  color: #991B1B; border-left: 3px solid #EF4444; }

        /* ── MOBILE ── */
        @media (max-width: 991px) {
            .admin-sidebar { transform: translateX(-100%); }
            .admin-sidebar.open { transform: translateX(0); }
            .admin-topbar { left: 0; }
            .admin-main { margin-left: 0; }
            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.5);
                z-index: 1039;
            }
            .sidebar-overlay.open { display: block; }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- ── Overlay mobile ── --}}
<div class="sidebar-overlay" id="sidebarOverlay"
     onclick="toggleSidebar()"></div>

{{-- ════════════════════════════════════
     SIDEBAR
════════════════════════════════════ --}}
<aside class="admin-sidebar" id="adminSidebar">

    {{-- Logo --}}
    <a class="sidebar-logo" href="{{ route('admin.dashboard') }}">
        <img src="{{ asset('images/logo/logo.png') }}"
             alt="L'unicreative"
             onerror="this.style.display='none'">
        <span><em>L'uni</em>creative<br>
            <small style="font-weight:400; font-size:.7rem;
                          color:rgba(255,255,255,.4);">
                Panel Admin
            </small>
        </span>
    </a>

    {{-- Navigation --}}
    <nav class="sidebar-nav">

        {{-- Principal --}}
        <div class="sidebar-section">Principal</div>

        <a href="{{ route('admin.dashboard') }}"
           class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i>
            Dashboard
        </a>

        {{-- Contenu --}}
        <div class="sidebar-section">Contenu</div>

        {{-- <a href="{{ route('admin.services.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.services*') ? 'active' : '' }}">
            <i class="bi bi-grid"></i>
            Services
        </a> --}}

        <a href="{{ route('admin.realisations.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.realisations*') ? 'active' : '' }}">
            <i class="bi bi-images"></i>
            Réalisations
        </a>

        {{-- <a href="{{ route('admin.clients.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.clients*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            Clients
        </a> --}}

        {{-- Demandes --}}
        <div class="sidebar-section">Demandes</div>

        <a href="{{ route('admin.messages.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.messages*') ? 'active' : '' }}">
            <i class="bi bi-envelope"></i>
            Messages
            @php $nonLus = \App\Models\Message::nonLus()->count(); @endphp
            @if($nonLus > 0)
                <span class="badge-count">{{ $nonLus }}</span>
            @endif
        </a>

        <a href="{{ route('admin.devis.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.devis*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text"></i>
            Devis
            @php $nouveauxDevis = \App\Models\Devis::nouveaux()->count(); @endphp
            @if($nouveauxDevis > 0)
                <span class="badge-count">{{ $nouveauxDevis }}</span>
            @endif
        </a>

        {{-- Carrière --}}
        <div class="sidebar-section">Carrière</div>

        <a href="{{ route('admin.offres.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.offres*') ? 'active' : '' }}">
            <i class="bi bi-briefcase"></i>
            Offres d'emploi
        </a>

        <a href="{{ route('admin.candidatures.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.candidatures*') ? 'active' : '' }}">
            <i class="bi bi-person-lines-fill"></i>
            Candidatures
            @php $nouvCandidatures = \App\Models\Candidature::recues()->count(); @endphp
            @if($nouvCandidatures > 0)
                <span class="badge-count">{{ $nouvCandidatures }}</span>
            @endif
        </a>

        {{-- Système --}}
        <div class="sidebar-section">Système</div>

        <a href="{{ route('admin.settings.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i>
            Paramètres
        </a>

        <a href="{{ route('home') }}" target="_blank"
           class="sidebar-link">
            <i class="bi bi-box-arrow-up-right"></i>
            Voir le site
        </a>

    </nav>

    {{-- Sidebar footer --}}
    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="sidebar-link w-100 text-start border-0 bg-transparent"
                    style="color: rgba(255,255,255,.5);">
                <i class="bi bi-box-arrow-left"></i>
                Déconnexion
            </button>
        </form>
    </div>

</aside>

{{-- ════════════════════════════════════
     TOPBAR
════════════════════════════════════ --}}
<header class="admin-topbar">

    {{-- Burger mobile --}}
    <div class="d-flex align-items-center gap-3">
        <button class="btn-icon d-lg-none border-0"
                onclick="toggleSidebar()"
                aria-label="Menu">
            <i class="bi bi-list" style="font-size:1.2rem;"></i>
        </button>
        <div>
            <div class="topbar-title">@yield('page_title', 'Dashboard')</div>
        </div>
    </div>

    {{-- Droite --}}
    <div class="topbar-right">

        {{-- Notif messages --}}
        @if(isset($nonLus) && $nonLus > 0)
            <a href="{{ route('admin.messages.index') }}"
               class="topbar-icon-btn" title="Messages non lus">
                <i class="bi bi-envelope"></i>
                <span class="dot"></span>
            </a>
        @endif

        {{-- Notif devis --}}
        @if(isset($nouveauxDevis) && $nouveauxDevis > 0)
            <a href="{{ route('admin.devis.index') }}"
               class="topbar-icon-btn" title="Nouveaux devis">
                <i class="bi bi-file-earmark-text"></i>
                <span class="dot"></span>
            </a>
        @endif

        {{-- User --}}
        <div class="dropdown">
            <div class="topbar-user" data-bs-toggle="dropdown">
                <div class="topbar-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                <i class="bi bi-chevron-down" style="font-size:.7rem;"></i>
            </div>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border"
                style="min-width:180px; font-size:.85rem;">
                <li>
                    <span class="dropdown-item-text small text-muted">
                        {{ auth()->user()->email }}
                    </span>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-left me-2"></i>Déconnexion
                        </button>
                    </form>
                </li>
            </ul>
        </div>

    </div>
</header>

{{-- ════════════════════════════════════
     CONTENU PRINCIPAL
════════════════════════════════════ --}}
<main class="admin-main">
    <div class="admin-content">

        {{-- Alerts session --}}
        @if(session('success'))
            <div class="alert-admin alert-success">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert-admin alert-error">
                <i class="bi bi-exclamation-triangle-fill"></i>
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </div>
</main>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function toggleSidebar() {
        document.getElementById('adminSidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('open');
    }
</script>

@stack('scripts')
</body>
</html>