<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Inscription - Dashboard Académique</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />

  <style>
    body {
      min-height: 100vh;
      background: linear-gradient(135deg, #0066cc 0%, #99cc00 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    }

    .auth-wrapper {
      width: 100%;
      max-width: 900px;
      background-color: #ffffff;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
      display: flex;
      flex-wrap: wrap;
    }

    .auth-illustration {
      background: linear-gradient(135deg, #198754 0%, #20c997 100%);
      color: white;
      padding: 40px 30px;
      flex: 1 1 40%;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .auth-illustration h2 {
      font-weight: 700;
      margin-bottom: 15px;
    }

    .auth-illustration p {
      opacity: 0.9;
      margin-bottom: 20px;
    }

    .auth-illustration .badge {
      background-color: rgba(255, 255, 255, 0.2);
      border-radius: 50px;
      padding: 8px 14px;
      font-size: 0.8rem;
      letter-spacing: 0.06em;
      text-transform: uppercase;
    }

    .auth-form {
      flex: 1 1 60%;
      padding: 40px 30px;
    }

    .auth-form .form-control {
      border-radius: 12px;
    }

    .auth-form .btn-primary {
      border-radius: 12px;
      padding: 10px;
      font-weight: 600;
    }

    .small-muted {
      font-size: 0.85rem;
      color: #6c757d;
    }

    @media (max-width: 767.98px) {
      body {
        padding: 20px;
      }
      .auth-illustration {
        display: none;
      }
    }
  </style>
</head>

<body>
  <div class="auth-wrapper">

    <!-- Colonne gauche -->
    <div class="auth-illustration">
      <div class="badge mb-3">
        <i class="bi bi-person-plus me-1"></i> Inscription
      </div>
      <h2>Créer un compte</h2>
      <p>
        Rejoins la plateforme académique pour accéder à toutes les fonctionnalités :
        gestion des élèves, notes, emplois du temps et suivi administratif.
      </p>
      <ul class="list-unstyled small">
        <li class="mb-2"><i class="bi bi-check-circle-fill me-2"></i>Accès sécurisé</li>
        <li class="mb-2"><i class="bi bi-check-circle-fill me-2"></i>Interface moderne</li>
        <li class="mb-2"><i class="bi bi-check-circle-fill me-2"></i>Données protégées</li>
      </ul>
    </div>

    <!-- Colonne droite : REGISTER -->
    <div class="auth-form">

      <div class="text-end mb-3 d-none d-md-block">
        <span class="small-muted">Déjà un compte ?</span>
        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm ms-2">
          Se connecter
        </a>
      </div>

      <h3 class="mb-1">Inscription</h3>
      <p class="small-muted mb-4">
        Remplis le formulaire pour créer ton compte.
      </p>

      <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
          <label for="name" class="form-label">Nom</label>
          <input type="text"
                 class="form-control @error('name') is-invalid @enderror"
                 id="name"
                 name="name"
                 value="{{ old('name') }}"
                 required autofocus>
          @error('name')
            <div class="invalid-feedback d-block">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Adresse email</label>
          <input type="email"
                 class="form-control @error('email') is-invalid @enderror"
                 id="email"
                 name="email"
                 value="{{ old('email') }}"
                 required>
          @error('email')
            <div class="invalid-feedback d-block">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Mot de passe</label>
          <input type="password"
                 class="form-control @error('password') is-invalid @enderror"
                 id="password"
                 name="password"
                 required>
          @error('password')
            <div class="invalid-feedback d-block">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-4">
          <label for="password_confirmation" class="form-label">
            Confirmer le mot de passe
          </label>
          <input type="password"
                 class="form-control"
                 id="password_confirmation"
                 name="password_confirmation"
                 required>
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-3">
          <i class="bi bi-person-check me-1"></i>Créer le compte
        </button>

        <div class="text-center small-muted">
          Déjà inscrit ?
          <a href="{{ route('login') }}">Se connecter</a>
        </div>

      </form>
    </div>
  </div>
</body>
</html>
