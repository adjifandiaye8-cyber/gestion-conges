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
        body { background: #f5f5f5; }
        .sidebar { width: 240px; min-height: 100vh; background: #fff; border-right: 1px solid #e5e5e5; position: fixed; top: 0; left: 0; }
        .sidebar .nav-link { color: #555; border-radius: 8px; margin: 2px 8px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #f0f0f0; color: #1a1a1a; font-weight: 500; }
        .main-content { margin-left: 240px; padding: 24px; }
        .topbar { background: #fff; border-bottom: 1px solid #e5e5e5; padding: 12px 24px; margin: -24px -24px 24px; }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="sidebar d-flex flex-column py-3">
        <div class="px-4 mb-3">
            <h6 class="fw-bold mb-0">GestionRH</h6>
            <small class="text-muted">Congés & Absences</small>
        </div>
        <ul class="nav flex-column px-2">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2 me-2"></i>Tableau de bord</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('agents.*') ? 'active' : '' }}" href="{{ route('agents.index') }}">
                    <i class="bi bi-people me-2"></i>Agents</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('conges.*') ? 'active' : '' }}" href="{{ route('conges.index') }}">
                    <i class="bi bi-calendar-check me-2"></i>Congés</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('absences.*') ? 'active' : '' }}" href="{{ route('absences.index') }}">
                    <i class="bi bi-calendar-x me-2"></i>Absences</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('rapports.*') ? 'active' : '' }}" href="{{ route('rapports.index') }}">
                    <i class="bi bi-file-earmark-bar-graph me-2"></i>Rapports</a>
            </li>
        </ul>
        <div class="mt-auto px-4 pb-2">
            <small class="text-muted">{{ auth()->user()->name ?? '' }}</small><br>
            <a href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();" class="small text-danger">Déconnexion</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        </div>
    </nav>

    <div class="main-content">
        <div class="topbar d-flex align-items-center justify-content-between">
            <h5 class="mb-0">@yield('title')</h5>
            <div>@yield('topbar-actions')</div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger mt-3">
                <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
