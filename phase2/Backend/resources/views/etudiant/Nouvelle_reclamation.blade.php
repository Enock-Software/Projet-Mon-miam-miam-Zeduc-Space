<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mon Miam Miam – Nouvelle réclamation</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
  <!-- Style de la page -->
<<<<<<< HEAD
  <link rel="stylesheet" href="{{ asset('css/etudiant/Nouvelle_reclamation.css') }}">
  <link rel="stylesheet" href="{{ asset('css/etudiant/Animations.css') }}">
=======
  <link rel="stylesheet" href="styles/Nouvelle_reclamation.css">
  <link rel="stylesheet" href="styles/animations.css">
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
</head>
<body>
  <div class="page">

    <!-- ========== SIDEBAR ========== -->
    <aside class="sidebar">
      <div class="logo">
<<<<<<< HEAD
        <img src="{{ asset('images/Logo.png') }}" alt="">
=======
        <img src="assets/logo.png" alt="">
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
        <span>Mon <em>Miam</em> Miam</span>
      </div>
      <p class="sidebar__title">Espace Étudiants</p>
      <nav class="nav">
<<<<<<< HEAD
        <a href="{{ route('etudiant.index') }}">Tableau de Bord</a>
        <a href="{{ route('etudiant.commander') }}">Commander</a>
        <a href="{{ route('etudiant.commandes') }}">Mes commandes</a>
        <a href="{{ route('etudiant.panier') }}">Panier</a>
        <a href="{{ route('etudiant.fidelite') }}">Fidélité</a>
        <a href="{{ route('etudiant.parrainage') }}">Parrainage</a>
        <a href="{{ route('etudiant.reclamations') }}" class="is-active">Réclamations</a>
        <a href="{{ route('etudiant.profil') }}">Profil</a>
=======
        <a href="index.html">Tableau de Bord</a>
        <a href="commander.html">Commander</a>
        <a href="Mes_commandes.html">Mes commandes</a>
        <a href="Panier.html">Panier</a>
        <a href="Fidelite.html">Fidélité</a>
        <a href="Parrainage.html">Parrainage</a>
        <a href="Reclamations.html" class="is-active">Réclamations</a>
        <a href="Profil.html">Profil</a>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
      </nav>
    </aside>

    <main>
      <header class="welcome">
        <small>Bienvenue!!!</small>
<<<<<<< HEAD
        <h1>{{ $utilisateur->nom }}</h1>
=======
        <h1>Britanny</h1>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
      </header>

      <div class="head">
        <h2>Nouvelle réclamation</h2>
<<<<<<< HEAD
        <a class="pill pill--ghost back" href="{{ route('etudiant.reclamations') }}">Retour</a>
      </div>

      <!-- Après l'envoi, on retourne à la liste des réclamations -->
      @if ($errors->any())
        <p role="alert">{{ $errors->first() }}</p>
      @endif
      <form class="form" action="{{ route('etudiant.reclamation.store') }}" method="POST">
        @csrf

        <div class="f">
          <label for="commande">Commande concernée</label>
          <select class="input" id="commande" name="id_commande">
            <option value="">Sans commande précise</option>
            @foreach ($commandes as $commande)
              <option value="{{ $commande->id_commande }}" @selected(old('id_commande') == $commande->id_commande)>
                Commande n°{{ $commande->id_commande }} — {{ \Illuminate\Support\Carbon::parse($commande->date_commande)->format('d/m/Y') }}
              </option>
            @endforeach
=======
        <a class="pill pill--ghost back" href="Reclamations.html">Retour</a>
      </div>

      <!-- Après l'envoi, on retourne à la liste des réclamations -->
      <form class="form" action="Reclamations.html">

        <div class="f">
          <label for="commande">Commande concernée</label>
          <select class="input" id="commande" required>
            <option value="" selected disabled>Choisir une commande</option>
            <option>n°216</option>
            <option>n°215</option>
            <option>n°214</option>
            <option>n°213</option>
            <option>n°212</option>
            <option>n°211</option>
            <option>n°210</option>
            <option>n°209</option>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
          </select>
        </div>

        <div class="f">
          <label for="motif">Motif</label>
<<<<<<< HEAD
          <input class="input" id="motif" name="objet" type="text" value="{{ old('objet') }}" maxlength="150" required>
=======
          <input class="input" id="motif" type="text" required>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
        </div>

        <div class="f">
          <label for="desc">Description</label>
<<<<<<< HEAD
          <textarea class="input" id="desc" name="description" maxlength="5000" required>{{ old('description') }}</textarea>
=======
          <textarea class="input" id="desc"></textarea>
        </div>

        <div class="f">
          <label for="photo">Photo (facultatif)</label>
          <input class="input" id="photo" type="file" accept="image/*">
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
        </div>

        <button class="pill pill--primary send" type="submit">Envoyer la réclamation</button>
      </form>
    </main>
  </div>
<<<<<<< HEAD
=======
  <script src="scripts/script.js"></script>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
</body>
</html>