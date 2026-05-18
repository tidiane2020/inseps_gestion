<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion {{ ucfirst($role) }} – INSEPS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #003f88, #0079d3);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
        }
        .login-card {
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 20px 50px rgba(0,0,0,.3);
            overflow: hidden;
            width: 100%;
            max-width: 420px;
        }
        .login-header {
            padding: 1.8rem 2rem 1.2rem;
            text-align: center;
            color: #fff;
        }
        .login-header-admin     { background: linear-gradient(135deg,#991b1b,#dc2626); }
        .login-header-directeur { background: linear-gradient(135deg,#1e3a8a,#1d4ed8); }
        .login-header-personnel { background: linear-gradient(135deg,#14532d,#16a34a); }

        .login-header img { height: 60px; margin-bottom: .8rem; }
        .login-header h5  { font-weight: 700; margin: 0; }
        .login-header p   { font-size: .85rem; opacity: .85; margin: .25rem 0 0; }
        .login-body { padding: 2rem; }
        .btn-back { font-size: .85rem; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="login-header login-header-{{ $role }}">
        <img src="{{ asset('images/logo.png') }}" alt="INSEPS" onerror="this.style.display='none'">
        <h5>
            @if($role === 'admin')       <i class="bi bi-shield-lock-fill me-1"></i> Administrateurs
            @elseif($role === 'directeur') <i class="bi bi-building me-1"></i> Direction Générale
            @else                          <i class="bi bi-person-badge-fill me-1"></i> Personnel INSEPS
            @endif
        </h5>
        <p>Institut National Supérieur de l'Éducation Populaire et du Sport</p>
    </div>

    <div class="login-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login', $role) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Login</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="login" class="form-control @error('login') is-invalid @enderror"
                           value="{{ old('login') }}" placeholder="Votre identifiant" autofocus required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Mot de passe</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>

            <div class="mb-4 form-check">
                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                <label class="form-check-label" for="remember">Se souvenir de moi</label>
            </div>

            <button type="submit" class="btn w-100 text-white fw-semibold
                @if($role === 'admin') btn-danger
                @elseif($role === 'directeur') btn-primary
                @else btn-success @endif">
                <i class="bi bi-box-arrow-in-right me-1"></i> Connexion
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="{{ route('home') }}" class="btn-back text-muted">
                <i class="bi bi-arrow-left"></i> Retour au portail
            </a>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
