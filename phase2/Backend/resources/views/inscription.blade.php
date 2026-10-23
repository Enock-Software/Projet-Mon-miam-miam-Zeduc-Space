<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription - Mon Miam Miam</title>
  <link rel="stylesheet" href="{{ asset('css/Authentification.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..700;1,400..700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

  <div class="auth-container auth-container--reverse">
    <!-- Formulaire Inscription Gauche -->
    <div class="auth-form">
      <div class="auth-form__header">
        <div class="auth-form__tag"><span class="dash"></span> INSCRIPTION <span class="dash"></span></div>
        <p class="auth-form__subtitle">Rejoignez la table du ZeDuc@Space en quelques secondes.</p>
      </div>

      <!-- Messages d'erreur / succès -->
      @if ($errors->any())
        <div style="color: red; font-size: 11px; margin-bottom: 12px; text-align: center;">
          <ul style="list-style: none; padding: 0;">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('register.post') }}" method="POST">
        @csrf

        <!-- Champ caché pour capturer le rôle sélectionné -->
        <input type="hidden" name="role" id="roleInput" value="etudiant">


        <div class="form-group--row">
          <div class="form-group">
            <label class="form-label">PRÉNOM</label>
            <input type="text" name="prenom" class="form-input" placeholder="Enock" value="{{ old('prenom') }}" required>
          </div>
          <div class="form-group">
            <label class="form-label">NOM</label>
            <input type="text" name="nom" class="form-input" placeholder="Mabounda" value="{{ old('nom') }}" required>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">ADRESSE E-MAIL</label>
          <input type="email" name="email" class="form-input" placeholder="prenom.nom@ucac-icam.com" value="{{ old('email') }}" required>
        </div>

        <div class="form-group">
          <label class="form-label">TÉLÉPHONE</label>
          <input type="tel" name="telephone" class="form-input" placeholder="+237 6** ** ** **" value="{{ old('telephone') }}" required>
        </div>

        <div class="form-group--row">
          <div class="form-group">
            <label class="form-label">MOT DE PASSE</label>
            <input type="password" name="mot_de_passe" class="form-input" required>
          </div>
          <div class="form-group">
            <label class="form-label">CONFIRMER</label>
            <input type="password" name="mot_de_passe_confirmation" class="form-input" required>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">CODE DE PARRAINAGE <span class="form-label--optional">(facultatif)</span></label>
          <input type="text" name="code_parrainage" class="form-input" placeholder="ex: ABC1D2" maxlength="6" value="{{ old('code_parrainage') }}" style="text-transform: uppercase;">
        </div>

        <label class="form-checkbox">
          <input type="checkbox" name="conditions" required>
          J'accepte les conditions d'utilisation de Mon Miam Miam
        </label>

        <button type="submit" class="btn-submit">Créer mon compte</button>
      </form>

      <div class="auth-form__footer">
<<<<<<< HEAD
        Déjà un compte? <a href="{{ route('connexion') }}">Se connecter</a>
=======
        Déjà un compte? <a href="{{ route('login') }}">Se connecter</a>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
      </div>
    </div>

    <!-- Bannière Visuelle Droite -->
    <div class="auth-banner">
      <div class="auth-banner__overlay" style="background-image: url('{{ asset('images/poulet-dg.jpeg') }}');"></div>
      <img src="{{ asset('images/floral.png') }}" alt="Motif floral" class="auth-banner__floral">

      <div class="auth-banner__brand" style="text-align: right;">
        Mon <span class="highlight">Miam</span> Miam
      </div>

      <div class="auth-banner__content" style="text-align: left; padding-left: 0; padding-right: 40px;">
        <div class="auth-banner__tag">BIENVENUE</div>
        <h2 class="auth-banner__title">Une place vous<br>est <em>réservée.</em></h2>
        <ul class="auth-banner__bullets">
          <li><span>★</span> Commandez en ligne, sans attente</li>
<<<<<<< HEAD
          <li><span>★</span> {{ $pointsPourReduction }} points = {{ number_format($montantReduction, 0, ',', ' ') }} F offerts</li>
=======
          <li><span>★</span> 15 points = 1000F offerts</li>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
          <li><span>★</span> Parrainez vos amis, gagnez des bonus</li>
        </ul>
      </div>
    </div>
  </div>

  <script>
    function selectRole(role, btn) {
      document.getElementById('roleInput').value = role;
      document.querySelectorAll('.form-toggle__btn').forEach(b => b.classList.remove('form-toggle__btn--active'));
      btn.classList.add('form-toggle__btn--active');
    }
  </script>
</body>
</html>