<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>GestionRH — @yield('title', 'Congés & Absences')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { background: #f0f2f5; font-family: 'Segoe UI', sans-serif; }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: linear-gradient(180deg, #1a3a6b 0%, #0d2145 100%);
            position: fixed;
            top: 0; left: 0;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 15px rgba(0,0,0,0.15);
            z-index: 100;
        }
        .sidebar-brand {
            padding: 24px 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-brand h5 {
            color: #fff;
            font-weight: 700;
            font-size: 18px;
            margin: 0;
            letter-spacing: 0.5px;
        }
        .sidebar-brand small {
            color: rgba(255,255,255,0.55);
            font-size: 12px;
        }
        .sidebar-menu {
            padding: 16px 12px;
            flex: 1;
        }
        .sidebar-label {
            color: rgba(255,255,255,0.35);
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 8px 10px 4px;
        }
        .nav-link {
            color: rgba(255,255,255,0.7) !important;
            border-radius: 10px;
            padding: 10px 14px;
            margin-bottom: 2px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            transition: all 0.2s;
        }
        .nav-link:hover {
            background: rgba(255,255,255,0.1) !important;
            color: #fff !important;
        }
        .nav-link.active {
            background: rgba(255,255,255,0.15) !important;
            color: #fff !important;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        .nav-link i { font-size: 16px; width: 20px; text-align: center; }
        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-footer .user-name {
            color: #fff;
            font-size: 13px;
            font-weight: 500;
        }
        .sidebar-footer .user-role {
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 20px;
            display: inline-block;
            margin: 4px 0;
        }
        .role-admin { background: #dc3545; color: #fff; }
        .role-gest  { background: #0dcaf0; color: #fff; }
        .sidebar-footer a {
            color: rgba(255,255,255,0.5);
            font-size: 12px;
            text-decoration: none;
        }
        .sidebar-footer a:hover { color: #ff6b6b; }

        /* ── MAIN ── */
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── TOPBAR ── */
        .topbar {
            background: #fff;
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            position: sticky;
            top: 0;
            z-index: 99;
        }
        .topbar h5 {
            font-size: 18px;
            font-weight: 600;
            color: #1a3a6b;
            margin: 0;
        }

        /* ── CONTENT ── */
        .page-content { padding: 24px 28px; flex: 1; }

        /* ── CARDS ── */
        .card {
            border: none !important;
            border-radius: 14px !important;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07) !important;
        }
        .card-header {
            background: #fff !important;
            border-bottom: 1px solid #f0f0f0 !important;
            border-radius: 14px 14px 0 0 !important;
            padding: 14px 20px !important;
            font-weight: 600;
        }
        .card-footer {
            background: #fff !important;
            border-top: 1px solid #f0f0f0 !important;
            border-radius: 0 0 14px 14px !important;
        }

        /* ── TABLES ── */
        .table th {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #888;
            border-bottom: 2px solid #f0f0f0 !important;
            padding: 12px 16px;
        }
        .table td {
            padding: 12px 16px;
            vertical-align: middle;
            border-color: #f5f5f5 !important;
            font-size: 14px;
        }
        .table-hover tbody tr:hover td {
            background: #f8f9ff !important;
        }
        .table-light th { background: #fafafa !important; }

        /* ── BADGES ── */
        .badge { font-weight: 500; letter-spacing: 0.02em; }

        /* ── BUTTONS ── */
        .btn { border-radius: 8px; font-size: 13px; font-weight: 500; }
        .btn-primary { background: #1a3a6b; border-color: #1a3a6b; }
        .btn-primary:hover { background: #0d2145; border-color: #0d2145; }

        /* ── FORMS ── */
        .form-control, .form-select {
            border-radius: 8px;
            border-color: #e5e5e5;
            font-size: 13px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #1a3a6b;
            box-shadow: 0 0 0 3px rgba(26,58,107,0.1);
        }
        .form-label { font-weight: 500; font-size: 13px; color: #444; }

        /* ── ALERTS ── */
        .alert { border-radius: 10px; border: none; font-size: 14px; }
        .alert-success { background: #d1fae5; color: #065f46; }
        .alert-danger  { background: #fee2e2; color: #991b1b; }
        .alert-info    { background: #dbeafe; color: #1e40af; }
        .alert-warning { background: #fef3c7; color: #92400e; }

        /* ── METRIC CARDS ── */
        .metric-card {
            border-radius: 14px;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }
        .metric-card .metric-icon {
            position: absolute;
            right: 16px;
            top: 16px;
            font-size: 32px;
            opacity: 0.15;
        }
        .metric-card .metric-label { font-size: 12px; font-weight: 500; opacity: 0.75; }
        .metric-card .metric-value { font-size: 32px; font-weight: 700; line-height: 1.2; }
    </style>
    @stack('styles')
</head>
<body>

<!-- SIDEBAR -->
<nav class="sidebar">
    <div class="sidebar-brand">
        <h5><i class="bi bi-building me-2"></i>GestionRH</h5>
        <small>Congés & Absences — Université</small>
    </div>

    <div class="sidebar-menu">
        <div class="sidebar-label">Navigation</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                    href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2"></i> Tableau de bord
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('agents.*') ? 'active' : '' }}"
                    href="{{ route('agents.index') }}">
                    <i class="bi bi-people"></i> Agents
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('conges.*') ? 'active' : '' }}"
                    href="{{ route('conges.index') }}">
                    <i class="bi bi-calendar-check"></i> Congés
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('absences.*') ? 'active' : '' }}"
                    href="{{ route('absences.index') }}">
                    <i class="bi bi-calendar-x"></i> Absences
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('rapports.*') ? 'active' : '' }}"
                    href="{{ route('rapports.index') }}">
                    <i class="bi bi-file-earmark-bar-graph"></i> Rapports
                </a>
            </li>
        </ul>

        <div class="sidebar-label mt-3">Paramètres</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('jours_feries.*') ? 'active' : '' }}"
                    href="{{ route('jours_feries.index') }}">
                    <i class="bi bi-calendar3"></i> Jours fériés
                </a>
            </li>
        </ul>
    </div>

    <div class="sidebar-footer">
        <div class="user-name">
            <i class="bi bi-person-circle me-1"></i>
            {{ auth()->user()->name ?? '' }}
        </div>
        <div>
            @if(auth()->check())
                <span class="user-role {{ auth()->user()->isAdmin() ? 'role-admin' : 'role-gest' }}">
                    <i class="bi bi-shield-check me-1"></i>
                    {{ auth()->user()->isAdmin() ? 'Administrateur' : 'Gestionnaire' }}
                </span>
            @endif
        </div>
        <a href="{{ route('logout') }}"
            onclick="event.preventDefault();document.getElementById('logout-form').submit();">
            <i class="bi bi-box-arrow-right me-1"></i>Déconnexion
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
    </div>
</nav>

<!-- MAIN -->
<div class="main-content">
    <!-- TOPBAR -->
    <div class="topbar">
        <h5><i class="bi bi-chevron-right me-2 text-muted" style="font-size:14px"></i>@yield('title')</h5>
        <div class="d-flex align-items-center gap-2">
            @yield('topbar-actions')
        </div>
    </div>

    <!-- ALERTS -->
    <div class="px-4 pt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- PAGE CONTENT -->
    <div class="page-content">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
