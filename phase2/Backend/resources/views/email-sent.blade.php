<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-mail envoyé - Mon Miam Miam</title>
  <link rel="stylesheet" href="{{ asset('css/forgotten-password.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..700;1,400..700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

  <div class="auth-container auth-container--email-sent">
    <!-- Bannière Visuelle Gauche -->
    <div class="auth-banner">
      <div class="auth-banner__overlay auth-banner__overlay--radial"></div>
      <img src="{{ asset('images/floral.png') }}" alt="Motif floral" class="auth-banner__floral">
      
      <div class="auth-banner__brand">
        <img src="{{ asset('images/Logo.png') }}" alt="" class="brand-logo">
        <span>Mon <span class="highlight">Miam</span> Miam</span>
      </div>
      <div class="auth-banner__content">
        <div class="auth-banner__tag">SÉCURITÉ</div>
        <h2 class="auth-banner__title">Lien <em>reçu&nbsp;?</em></h2>
        <p class="auth-banner__desc">Suivez les instructions indiquées.</p>
      </div>
    </div>

    <!-- Message de Confirmation Droite -->
    <div class="auth-form">
      <div class="auth-form__header" style="text-align: left;">
        <div class="auth-form__tag">E-MAIL ENVOYÉ</div>
        <h1 class="auth-form__title" style="font-size: 24px; line-height: 1.2;">Consultez votre boîte mail</h1>
        <p class="auth-form__subtitle" style="margin-top: 10px; line-height: 1.5;">
          Si un compte correspond à cette adresse, un lien de réinitialisation vient d'être envoyé. Il est valable <strong>5 minutes</strong> et utilisable une seule fois.
        </p>
      </div>

      @if (session('status'))
        <div style="background-color: #f6efe6; padding: 10px; margin-bottom: 15px; border-radius: 5px; font-size: 13px; color: #5a4a32;">
          {{ session('status') }}
        </div>
      @endif

<<<<<<< HEAD
      <a href="{{ route('password.request') }}" class="btn-outline-white" style="width: 100%; text-align: center; display: block; text-decoration: none;">Demander un nouveau lien</a>
=======
      <div class="email-sent-actions">
        <!-- Lien "J'ai cliqué sur le lien" qui vérifie l'action et redirige vers le formulaire de nouveau mot de passe -->
        <a href="{{ route('password.reset.form', ['token' => 'demo-token']) }}" class="btn-submit" style="text-align: center; display: block; text-decoration: none;">J'ai cliqué sur le lien</a>
        
        <!-- Formulaire pour renvoyer le lien si besoin -->
        <form action="{{ route('password.email') }}" method="POST" style="margin-top: 10px;">
          @csrf
          <input type="hidden" name="email" value="{{ session('reset_email') }}">
          <button type="submit" class="btn-outline-white" style="width: 100%; cursor: pointer;">Renvoyer le lien</button>
        </form>
      </div>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027

      <a href="{{ route('connexion') }}" class="auth-form__back">&larr; Retour à la connexion</a>

      <div class="security-info-box">
        Pour votre sécurité, ce message est identique que l'adresse existe ou non.
      </div>
    </div>
  </div>

</body>
</html>