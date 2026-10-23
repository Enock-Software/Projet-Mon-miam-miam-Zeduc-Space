<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nouveau mot de passe - Mon Miam Miam</title>
  <link rel="stylesheet" href="{{ asset('css/reset-password.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..700;1,400..700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

  <div class="auth-container auth-container--reset">
    <!-- Bannière Visuelle Gauche -->
    <div class="auth-banner">
      <div class="auth-banner__overlay auth-banner__overlay--radial"></div>
      <img src="{{ asset('images/floral.png') }}" alt="Motif floral" class="auth-banner__floral">
      
      <div class="auth-banner__brand">
        <img src="{{ asset('images/Logo.png') }}" alt="" class="brand-logo">
        <span>Mon <span class="highlight">Miam</span> Miam</span>
      </div>

      <div class="auth-banner__content">
        <div class="auth-banner__tag">NOUVEAU DÉPART</div>
        <h2 class="auth-banner__title">Choisissez un mot de passe<br><em>solide.</em></h2>
        <p class="auth-banner__desc">Il remplacera l'ancien sur tous vos appareils.</p>
      </div>
    </div>

    <!-- Formulaire Réinitialisation Droite -->
    <div class="auth-form">
      <div class="auth-form__header">
        <div class="auth-form__tag">NOUVEAU MOT DE PASSE</div>
        <h1 class="auth-form__title">Créer un nouveau mot<br>de passe</h1>
<<<<<<< HEAD
        <p class="auth-form__subtitle">Ce lien expire 60 minutes après son envoi.</p>
=======
        <p class="auth-form__subtitle">Lien valide &ndash; expire dans 28 min.</p>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
      </div>

      @if ($errors->any())
        <div style="color: red; font-size: 12px; margin-bottom: 15px;">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('password.update') }}" method="POST">
        @csrf
        <input type="hidden" name="token" value="{{ $token ?? '' }}">
<<<<<<< HEAD
        <input type="hidden" name="email" value="{{ $email }}">
=======
        <input type="hidden" name="email" value="{{ request('email') }}">
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027

        <div class="form-group">
          <label class="form-label">NOUVEAU MOT DE PASSE</label>
          <input type="password" name="password" class="form-input" required>
        </div>

        <div class="form-group">
          <label class="form-label">CONFIRMER</label>
          <input type="password" name="password_confirmation" class="form-input" required>
        </div>

        <ul class="password-rules">
          <li>Au moins 8 caractères</li>
          <li>Une majuscule</li>
          <li>Un chiffre</li>
          <li>Les deux mots de passe sont identiques</li>
        </ul>
        <button type="submit" class="btn-submit">Enregistrer le mot de passe</button>
      </form>
    </div>
  </div>

</body>
</html>