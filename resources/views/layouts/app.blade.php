<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'INSEPS – Gestion des Fournitures et Matériels')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">

    <style>
        :root {
            --inseps-blue:  #003f88;
            --inseps-green: #009933;
            --inseps-gold:  #ffcb00;
        }

        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; }

        /* ── Navbar ─────────────────────────────────────────────── */
        .navbar-inseps {
            background: linear-gradient(135deg, var(--inseps-blue) 0%, #005db8 100%);
            box-shadow: 0 2px 8px rgba(0,0,0,.25);
        }
        .navbar-inseps .navbar-brand img { height: 50px; }
        .navbar-inseps .navbar-brand .brand-text {
            color: #fff;
            font-weight: 700;
            font-size: .95rem;
            line-height: 1.2;
        }
        .navbar-inseps .brand-sub { color: var(--inseps-gold); font-size: .75rem; }
        .navbar-inseps .nav-link  { color: rgba(255,255,255,.88) !important; font-size: .88rem; }
        .navbar-inseps .nav-link:hover, .navbar-inseps .nav-link.active {
            color: var(--inseps-gold) !important;
        }
        .navbar-inseps .dropdown-menu { border: none; box-shadow: 0 4px 12px rgba(0,0,0,.15); }

        /* ── Header banner ──────────────────────────────────────── */
        .page-header {
            background: linear-gradient(135deg, var(--inseps-blue), #005db8);
            color: #fff;
            padding: 1rem 1.5rem;
            border-radius: .5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 6px rgba(0,63,136,.3);
        }
        .page-header h4 { margin: 0; font-weight: 600; }
        .page-header p  { margin: 0; font-size: .85rem; opacity: .8; }

        /* ── Cards / Tables ─────────────────────────────────────── */
        .card { border: none; border-radius: .75rem; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        .card-header { border-radius: .75rem .75rem 0 0 !important; font-weight: 600; }
        .table thead th { background: var(--inseps-blue); color: #fff; border: none; font-size: .85rem; }
        .table-hover tbody tr:hover { background: #e8f0fe; }

        /* ── Badges for roles ───────────────────────────────────── */
        .badge-admin     { background: #dc3545; }
        .badge-directeur { background: #0d6efd; }
        .badge-personnel { background: #198754; }

        /* ── Sidebar highlight for active nav ───────────────────── */
        .nav-pills .nav-link.active {
            background: var(--inseps-blue);
        }

        /* ── Footer ─────────────────────────────────────────────── */
        footer {
            background: var(--inseps-blue);
            color: rgba(255,255,255,.7);
            font-size: .8rem;
            padding: .8rem 0;
            margin-top: 3rem;
        }
        footer a { color: var(--inseps-gold); }

        /* ── Print ──────────────────────────────────────────────── */
        @media print {
            .navbar-inseps, footer, .btn, .no-print { display: none !important; }
            .card { box-shadow: none !important; }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- ── Navbar ─────────────────────────────────────────────────────────── --}}
@auth
<nav class="navbar navbar-expand-lg navbar-inseps">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('fournitures.index') }}">
            <img src="{{ asset('images/logo.png') }}" alt="INSEPS" onerror="this.style.display='none'">
            <div class="brand-text">
                INSEPS
                <div class="brand-sub">Gestion Fournitures & Matériels</div>
            </div>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('fournitures.*') ? 'active' : '' }}"
                       href="{{ route('fournitures.index') }}">
                        <i class="bi bi-box-seam"></i> Stock Fournitures
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('materiels.*') ? 'active' : '' }}"
                       href="{{ route('materiels.index') }}">
                        <i class="bi bi-tools"></i> Stock Matériels
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('besoins.*') ? 'active' : '' }}"
                       href="{{ route('besoins.index') }}">
                        <i class="bi bi-card-checklist"></i> Expressions de Besoins
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('consommations.*','bons-entrees.*','demandes.*') ? 'active' : '' }}"
                       href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-arrow-left-right"></i> Consommations
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('consommations.index') }}">
                            <i class="bi bi-list-check"></i> Remises & Reprises</a></li>
                        <li><a class="dropdown-item" href="{{ route('bons-entrees.index') }}">
                            <i class="bi bi-file-earmark-text"></i> Bons d'Entrée</a></li>
                        <li><a class="dropdown-item" href="{{ route('demandes.index') }}">
                            <i class="bi bi-envelope-open"></i> Demandes Reçues</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('fournisseurs.*') ? 'active' : '' }}"
                       href="{{ route('fournisseurs.index') }}">
                        <i class="bi bi-shop"></i> Fournisseurs
                    </a>
                </li>
                @if(auth()->user()->isAdmin() || auth()->user()->isDirecteur())
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('personnels.*') ? 'active' : '' }}"
                       href="{{ route('personnels.index') }}">
                        <i class="bi bi-people"></i> Utilisateurs
                    </a>
                </li>
                @endif
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-1" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle fs-5"></i>
                        <span>{{ auth()->user()->full_name }}</span>
                        <span class="badge ms-1
                            {{ auth()->user()->isAdmin() ? 'badge-admin' :
                               (auth()->user()->isDirecteur() ? 'badge-directeur' : 'badge-personnel') }}">
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right"></i> Déconnexion
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
@endauth

{{-- ── Main content ──────────────────────────────────────────────────────── --}}
<main class="container-fluid py-4 px-4">
    {{-- Flash messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

{{-- ── Footer ─────────────────────────────────────────────────────────── --}}
<footer class="text-center">
    <div class="container">
        Institut National Supérieur de l'Éducation Populaire et du Sport (INSEPS) –
        Gestion des Fournitures et Matériels &copy; {{ date('Y') }}
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Auto-dismiss alerts after 5s
    document.querySelectorAll('.alert-dismissible').forEach(el => {
        setTimeout(() => { new bootstrap.Alert(el).close(); }, 5000);
    });

    // Print function
    function imprimer(divId) {
        const contents  = document.getElementById(divId).innerHTML;
        const original  = document.body.innerHTML;
        document.body.innerHTML = contents;
        window.print();
        document.body.innerHTML = original;
        window.location.reload();
    }
</script>
@stack('scripts')
</body>
</html>
