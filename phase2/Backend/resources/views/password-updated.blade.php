<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mot de passe mis à jour - Mon Miam Miam</title>
  <link rel="stylesheet" href="{{ asset('css/password-updated.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..700;1,400..700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

  <div class="auth-container">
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

    <div class="auth-form">
      <div class="auth-form__header">
        <div class="auth-form__tag">C'EST FAIT!</div>
        <h1 class="auth-form__title">Mot de passe mis à jour</h1>
        <p class="auth-form__subtitle">
          Vous pouvez maintenant vous connecter avec votre nouveau mot de passe. Les anciennes sessions seront déconnectées.
        </p>
      </div>

      <div style="margin-top: 15px;">
        <a href="{{ route('connexion') }}" class="btn-submit" style="display: block; text-align: center; text-decoration: none;">Se connecter</a>
      </div>

      <div class="info-box">
        Si le lien est expiré ou déjà utilisé, un message d'erreur proposera d'en demander un nouveau.
      </div>
    </div>
  </div>

</body>
</html>