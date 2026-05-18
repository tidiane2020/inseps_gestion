<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INSEPS – Gestion des Fournitures et Matériels</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #003f88 0%, #005db8 60%, #0079d3 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .hero-header {
            background: rgba(255,255,255,.08);
            backdrop-filter: blur(6px);
            color: #fff;
            padding: 2rem 0;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }
        .hero-header h1  { font-weight: 700; font-size: 1.8rem; }
        .hero-header h2  { font-size: 1rem; opacity: .85; }
        .hero-header img { height: 90px; }

        .portal-card {
            background: rgba(255,255,255,.97);
            border-radius: 1rem;
            padding: 2.5rem 2rem;
            text-align: center;
            transition: transform .25s, box-shadow .25s;
            cursor: pointer;
            border: 3px solid transparent;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .portal-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0,0,0,.25);
            color: inherit;
        }
        .portal-card .icon-bg {
            width: 72px; height: 72px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1rem;
            font-size: 2rem;
        }
        .portal-card h5 { font-weight: 700; }
        .portal-card p  { font-size: .88rem; color: #666; }

        .card-admin     .icon-bg { background: #fee2e2; color: #dc2626; }
        .card-direction .icon-bg { background: #dbeafe; color: #1d4ed8; }
        .card-personnel .icon-bg { background: #dcfce7; color: #16a34a; }
        .card-admin:hover     { border-color: #dc2626; }
        .card-direction:hover { border-color: #1d4ed8; }
        .card-personnel:hover { border-color: #16a34a; }

        footer { color: rgba(255,255,255,.6); font-size: .8rem; padding: 1.2rem 0; text-align: center; margin-top: auto; }
    </style>
</head>
<body>

<div class="hero-header">
    <div class="container">
        <img src="{{ asset('images/logo.png') }}" alt="INSEPS" class="mb-3"
             onerror="this.style.display='none'">
        <h1>Institut National Supérieur de l'Éducation Populaire et du Sport</h1>
        <h2><i class="bi bi-box-seam me-2"></i>GESTION DES FOURNITURES ET MATÉRIELS</h2>
    </div>
</div>

<main class="container py-5 flex-grow-1">
    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <div class="row justify-content-center g-4">
        {{-- Portail Admin --}}
        <div class="col-md-4">
            <a href="{{ route('login.form', 'admin') }}" class="portal-card card-admin">
                <div class="icon-bg"><i class="bi bi-shield-lock-fill"></i></div>
                <h5>Compte Administrateurs</h5>
                <p>Accès complet : gestion des stocks, utilisateurs, paramétrage du système.</p>
                <button class="btn btn-danger w-100 mt-2">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Connexion Admin
                </button>
            </a>
        </div>

        {{-- Portail Direction --}}
        <div class="col-md-4">
            <a href="{{ route('login.form', 'directeur') }}" class="portal-card card-direction">
                <div class="icon-bg"><i class="bi bi-building"></i></div>
                <h5>Direction Générale</h5>
                <p>Supervision des stocks, validation des demandes, bons d'entrée et rapports.</p>
                <button class="btn btn-primary w-100 mt-2">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Connexion Direction
                </button>
            </a>
        </div>

        {{-- Portail Personnel --}}
        <div class="col-md-4">
            <a href="{{ route('login.form', 'personnel') }}" class="portal-card card-personnel">
                <div class="icon-bg"><i class="bi bi-person-badge-fill"></i></div>
                <h5>Personnel INSEPS</h5>
                <p>Consultation des stocks, soumission de demandes, suivi des affectations.</p>
                <button class="btn btn-success w-100 mt-2">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Connexion Personnel
                </button>
            </a>
        </div>
    </div>
</main>

<footer>
    INSEPS – Gestion des Fournitures et Matériels &copy; {{ date('Y') }} | Université Cheikh Anta Diop de Dakar
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
