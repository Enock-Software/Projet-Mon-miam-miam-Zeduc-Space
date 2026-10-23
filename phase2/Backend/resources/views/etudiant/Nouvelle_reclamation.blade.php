<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mon Miam Miam – Nouvelle réclamation</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
  <!-- Style de la page -->
  <link rel="stylesheet" href="{{ asset('css/etudiant/Nouvelle_reclamation.css') }}">
  <link rel="stylesheet" href="{{ asset('css/etudiant/Animations.css') }}">
</head>
<body>
  <div class="page">

    <!-- ========== SIDEBAR ========== -->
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
        <a href="{{ route('etudiant.reclamations') }}" class="is-active">Réclamations</a>
        <a href="{{ route('etudiant.profil') }}">Profil</a>
      </nav>
    </aside>

    <main>
      <header class="welcome">
        <small>Bienvenue!!!</small>
        <h1>{{ $utilisateur->nom }}</h1>
      </header>

      <div class="head">
        <h2>Nouvelle réclamation</h2>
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
          </select>
        </div>

        <div class="f">
          <label for="motif">Motif</label>
          <input class="input" id="motif" name="objet" type="text" value="{{ old('objet') }}" maxlength="150" required>
        </div>

        <div class="f">
          <label for="desc">Description</label>
          <textarea class="input" id="desc" name="description" maxlength="5000" required>{{ old('description') }}</textarea>
        </div>

        <button class="pill pill--primary send" type="submit">Envoyer la réclamation</button>
      </form>
    </main>
  </div>
</body>
</html>