<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Connexion - Dashboard Académique</title>

  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"
  />

  <style>
    body {
      min-height: 100vh;
      background: linear-gradient(135deg, #0066cc 0%, #99cc00 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI",
        sans-serif;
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
      background: linear-gradient(135deg, #0d6efd 0%, #6f42c1 100%);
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

    .form-check-label a {
      text-decoration: none;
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
    <!-- Colonne gauche : illustration / texte -->
    <div class="auth-illustration">
      <div class="badge mb-3">
        <i class="bi bi-mortarboard me-1"></i> Portail académique
      </div>
      <h2>Bienvenue sur le portail scolaire</h2>
      <p>
        Connecte-toi pour accéder à ton dashboard, gérer les élèves, les notes,
        l'emploi du temps et les informations administratives.
      </p>
      <ul class="list-unstyled small">
        <li class="mb-2">
          <i class="bi bi-check-circle-fill me-2"></i>Suivi des élèves en temps réel
        </li>
        <li class="mb-2">
          <i class="bi bi-check-circle-fill me-2"></i>Gestion des classes et matières
        </li>
        <li class="mb-2">
          <i class="bi bi-check-circle-fill me-2"></i>Calendrier académique intégré
        </li>
      </ul>
    </div>

    <!-- Colonne droite : formulaire de login -->
    <div class="auth-form">
      <div class="text-end mb-3 d-none d-md-block">
        <span class="small-muted">Pas encore de compte ?</span>
        <a href="{{ route('register') }}" class="btn btn-outline-primary btn-sm ms-2">
          S'inscrire
        </a>
      </div>

      <h3 class="mb-1">Connexion</h3>
      <p class="small-muted mb-4">
        Entre tes identifiants pour accéder à la plateforme.
      </p>

      <!-- Messages d'erreur -->
      @if($errors->any())
      <div class="alert alert-danger" role="alert">
        @foreach($errors->all() as $error)
          {{ $error }}<br>
        @endforeach
      </div>
      @endif

      @if(session('status'))
      <div class="alert alert-info" role="alert">
        {{ session('status') }}
      </div>
      @endif

      <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
        @csrf

        <div class="mb-3">
          <label for="email" class="form-label">Adresse email</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input
              type="email"
              class="form-control @error('email') is-invalid @enderror"
              id="email"
              name="email"
              value="{{ old('email') }}"
              placeholder="ex: prenom.nom@ecole.fr"
              required
              autofocus
            />
          </div>
          @error('email')
            <div class="invalid-feedback d-block">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Mot de passe</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input
              type="password"
              class="form-control @error('password') is-invalid @enderror"
              id="password"
              name="password"
              placeholder="Votre mot de passe"
              required
            />
            <button
              class="btn btn-outline-secondary"
              type="button"
              id="togglePassword"
            >
              <i class="bi bi-eye-slash" id="passwordIcon"></i>
            </button>
          </div>
          @error('password')
            <div class="invalid-feedback d-block">{{ $message }}</div>
          @enderror
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="form-check">
            <input
              class="form-check-input"
              type="checkbox"
              name="remember"
              id="remember"
              {{ old('remember') ? 'checked' : '' }}
            />
            <label class="form-check-label" for="remember">
              Se souvenir de moi
            </label>
          </div>
          @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="small">Mot de passe oublié ?</a>
          @endif
        </div>

        <button type="submit" class="btn btn-primary w-100 mb-3">
          <i class="bi bi-box-arrow-in-right me-1"></i>Se connecter
        </button>

        <div class="text-center small-muted">
          Tu n'as pas encore de compte ?
          <a href="{{ route('register') }}">
            Créer un compte
          </a>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL REGISTER (optionnel - si vous voulez garder le modal) -->
  @if(false) <!-- Mettez à true si vous voulez utiliser le modal au lieu de la page séparée -->
  <div
    class="modal fade"
    id="registerModal"
    tabindex="-1"
    aria-hidden="true"
  >
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">
            <i class="bi bi-person-plus me-1"></i>Créer un compte
          </h5>
          <button
            type="button"
            class="btn-close"
            data-bs-dismiss="modal"
          ></button>
        </div>
        <div class="modal-body">
          <p class="text-center">Pour créer un compte, veuillez utiliser la page d'inscription.</p>
        </div>
        <div class="modal-footer">
          <button
            type="button"
            class="btn btn-outline-secondary"
            data-bs-dismiss="modal"
          >
            Fermer
          </button>
          <a href="{{ route('register') }}" class="btn btn-primary">
            Aller à l'inscription
          </a>
        </div>
      </div>
    </div>
  </div>
  @endif

  <!-- Bootstrap JS + Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // -----------------------------
    // 1) Toggle mot de passe visible/invisible
    // -----------------------------
    const togglePasswordBtn = document.getElementById("togglePassword");
    const passwordInput = document.getElementById("password");
    const passwordIcon = document.getElementById("passwordIcon");

    if (togglePasswordBtn && passwordInput && passwordIcon) {
      togglePasswordBtn.addEventListener("click", () => {
        const type =
          passwordInput.getAttribute("type") === "password" ? "text" : "password";
        passwordInput.setAttribute("type", type);
        passwordIcon.classList.toggle("bi-eye");
        passwordIcon.classList.toggle("bi-eye-slash");
      });
    }

    // -----------------------------
    // 2) Validation Bootstrap côté client
    // -----------------------------
    const loginForm = document.getElementById("loginForm");

    if (loginForm) {
      loginForm.addEventListener("submit", function (event) {
        if (!loginForm.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
          loginForm.classList.add("was-validated");
        }
      });

      // Ajouter la validation Bootstrap aux champs
      const inputs = loginForm.querySelectorAll('input[required]');
      inputs.forEach(input => {
        input.addEventListener('input', () => {
          if (input.value.trim() !== '') {
            input.classList.remove('is-invalid');
          }
        });
      });
    }

    // -----------------------------
    // 3) Gestion du modal register (si activé)
    // -----------------------------
    @if(false) <!-- Si le modal est activé -->
    const registerModal = document.getElementById('registerModal');
    if (registerModal) {
      const registerModalInstance = new bootstrap.Modal(registerModal);

      // Ouvrir le modal si des erreurs d'inscription sont présentes dans la session
      @if(session('register_errors'))
        registerModalInstance.show();
      @endif
    }
    @endif
  </script>
</body>
</html>
