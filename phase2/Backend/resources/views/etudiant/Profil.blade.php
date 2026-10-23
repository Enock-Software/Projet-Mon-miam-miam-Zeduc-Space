<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mon Miam Miam – Profil</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/etudiant/Profil.css') }}">
  <link rel="stylesheet" href="{{ asset('css/etudiant/Animations.css') }}">
</head>
<body>
  <div class="page">
    <aside class="sidebar">
      <div class="logo">
        <img src="{{ asset('images/Logo.png') }}" alt="">
        <span>Mon <em>Miam</em> Miam</span>
      </div>
      <p class="sidebar__title">Espace Étudiants</p>
      <nav class="nav">
        <a href="{{ route('etudiant.index') }}">Tableau de Bord</a>
        <a href="{{ route('etudiant.commander') }}">Commander</a>
        <a href="{{ route('etudiant.commandes') }}">Mes commandes</a>
        <a href="{{ route('etudiant.panier') }}">Panier</a>
        <a href="{{ route('etudiant.fidelite') }}">Fidélité</a>
        <a href="{{ route('etudiant.parrainage') }}">Parrainage</a>
        <a href="{{ route('etudiant.reclamations') }}">Réclamations</a>
        <a href="{{ route('etudiant.profil') }}" class="is-active">Profil</a>
      </nav>
    </aside>

    <main>
      <header class="welcome">
        <small>Bienvenue !!!</small>
        <h1>{{ $utilisateur->nom }}</h1>
      </header>
      @if (session('success'))
        <p role="status">{{ session('success') }}</p>
      @endif
      @if ($errors->any())
        <p role="alert">{{ $errors->first() }}</p>
      @endif

      <h2 class="title">Profil</h2>
      <form action="{{ route('etudiant.profil.update') }}" method="POST">
        @csrf
        @method('PUT')
        <section class="profile">
          <div class="card card--info">
            <h3 class="card__title">Informations personnelles</h3>
            <div class="f">
              <label for="nom">Nom</label>
              <input class="input" id="nom" name="nom" type="text" value="{{ old('nom', $utilisateur->nom) }}" autocomplete="name" required>
            </div>
            <div class="f">
              <label for="email">Email</label>
              <input class="input" id="email" name="email" type="email" value="{{ old('email', $utilisateur->email) }}" autocomplete="email" required>
            </div>
            <div class="f">
              <label for="tel">Téléphone</label>
              <input class="input" id="tel" name="telephone" type="tel" value="{{ old('telephone', $utilisateur->telephone) }}" autocomplete="tel">
            </div>
            <div class="f">
              <label for="lieu">Localisation de livraison</label>
              <input class="input" id="lieu" name="localisation" type="text" value="{{ old('localisation', $utilisateur->localisation) }}">
            </div>
            <button class="pill pill--primary save" type="submit">Enregistrer</button>
          </div>

          <div class="card card--pw">
            <h3 class="card__title">Changer le mot de passe (facultatif)</h3>
            <div class="f2">
              <label for="actuel">Mot de passe actuel</label>
              <input class="input" id="actuel" name="mot_de_passe_actuel" type="password" autocomplete="current-password">
            </div>
            <div class="f2">
              <label for="nouveau">Nouveau mot de passe</label>
              <input class="input" id="nouveau" name="mot_de_passe" type="password" autocomplete="new-password" minlength="8">
            </div>
            <div class="f2">
              <label for="confirmation">Confirmer le nouveau mot de passe</label>
              <input class="input" id="confirmation" name="mot_de_passe_confirmation" type="password" autocomplete="new-password" minlength="8">
            </div>
            <button class="pill pill--primary change" type="submit">Enregistrer le profil</button>
            <a class="pill pill--dark logout" href="{{ route('deconnexion') }}">Se déconnecter</a>
          </div>
        </section>
      </form>
    </main>
  </div>
</body>
</html>
