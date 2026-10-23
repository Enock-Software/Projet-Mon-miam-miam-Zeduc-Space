<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mot de passe oublié - Mon Miam Miam</title>
  <link rel="stylesheet" href="{{ asset('css/forgotten-password.css') }}">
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
        <div class="auth-banner__tag">SÉCURITÉ</div>
        <h2 class="auth-banner__title">Un oubli?<br><em>Rien de grave.</em></h2>
        <p class="auth-banner__desc">Nous vous envoyons un lien sécurisé pour choisir un nouveau mot de passe.</p>
      </div>
    </div>

    <div class="auth-form">
       <a href="{{ route('connexion') }}" class="auth-form__back">&larr; Retour à la connexion</a>
      <div class="auth-form__header" style="text-align: left;">
        <div class="auth-form__tag">MOT DE PASSE OUBLIÉ</div>
        <h1 class="auth-form__title">Réinitialiser</h1>
        <p class="auth-form__subtitle">Entrez l'adresse e-mail de votre compte. Si elle existe, vous recevrez un lien de réinitialisation.</p>
      </div>

<<<<<<< HEAD
      @if ($errors->any())
        <div role="alert" style="color: red; font-size: 13px; margin-top: 15px;">
          {{ $errors->first() }}
        </div>
      @endif

=======
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
      <form action="{{ route('password.email') }}" method="POST">
        @csrf
        <div class="form-group" style="margin-top: 20px;">
          <label class="form-label">Adresse e-mail</label>
<<<<<<< HEAD
          <input type="email" name="email" class="form-input" placeholder="prénom.nom@ucac-icam.com" value="{{ old('email') }}" required>
=======
          <input type="email" name="email" class="form-input" placeholder="prénom.nom@ucac-icam.com" required>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
        </div>
        <button type="submit" class="btn-submit" style="margin-top: 15px;">Envoyer le lien</button>
      </form>
    </div>
  </div>

</body>
</html>