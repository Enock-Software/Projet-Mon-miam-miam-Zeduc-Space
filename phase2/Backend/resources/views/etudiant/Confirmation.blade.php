<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mon Miam Miam – Commande confirmée</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/etudiant/Confirmation.css') }}">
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
        <a href="{{ route('etudiant.panier') }}" class="is-active">Panier</a>
        <a href="{{ route('etudiant.fidelite') }}">Fidélité</a>
        <a href="{{ route('etudiant.parrainage') }}">Parrainage</a>
        <a href="{{ route('etudiant.reclamations') }}">Réclamations</a>
        <a href="{{ route('etudiant.profil') }}">Profil</a>
      </nav>
    </aside>

    <main>
      <header class="welcome">
        <small>Bienvenue !!!</small>
        <h1>{{ $utilisateur->nom }}</h1>
      </header>
      <section class="done">
        <h2 class="done__title">{{ session('success', 'Commande confirmée') }}</h2>
        <p class="done__sub">Votre numéro de commande</p>
        <p class="done__num">n°{{ $commande->id_commande }}</p>
        <p class="done__info">
          Vous avez gagné <b>{{ $commande->points_accumules }} point(s)</b>.
          Statut : <span class="badge">{{ str_replace('_', ' ', ucfirst($commande->statut)) }}</span>
        </p>
        <div class="done__actions">
          <a class="pill pill--primary" href="{{ route('etudiant.commandes') }}">Suivre ma commande</a>
          <a class="pill pill--ghost" href="{{ route('etudiant.index') }}">Retour au tableau de bord</a>
        </div>
      </section>
    </main>
  </div>
</body>
</html>
