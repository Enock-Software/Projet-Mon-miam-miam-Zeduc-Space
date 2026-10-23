<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Mon Miam Miam – Commander</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
  <!-- 1) styles communs (sidebar...)  2) styles propres à cette page -->
  {{-- asset() génère le bon chemin vers les fichiers placés dans le dossier public/ de Laravel. --}}
  <link rel="stylesheet" href="{{ asset('css/etudiant/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/etudiant/Commander.css') }}">
  <link rel="stylesheet" href="{{ asset('css/etudiant/Animations.css') }}">
   </head>
<body>
  <div class="page">

    <!-- ========== SIDEBAR ========== -->
    <aside class="sidebar">
      <div class="logo">
        <img class="logo__badge" src="{{ asset('images/Logo.png') }}" alt="">
        <span class="logo__text">Mon <em>Miam</em> Miam</span>
      </div>
      <p class="sidebar__title">Espace Étudiants</p>
      <nav class="nav">
        <a href="{{ route('etudiant.index') }}" class="nav__link">Tableau de Bord</a>
        <a href="{{ route('etudiant.commander') }}" class="nav__link is-active">Commander</a>
        <a href="{{ route('etudiant.commandes') }}" class="nav__link">Mes commandes</a>
        <a href="{{ route('etudiant.panier') }}" class="nav__link" id="cart-nav-link">
            Panier <span class="cart-badge" id="cart-badge">{{ $nombreArticlesPanier }}</span>
        </a>
        <a href="{{ route('etudiant.fidelite') }}" class="nav__link">Fidélité</a>
        <a href="{{ route('etudiant.parrainage') }}" class="nav__link">Parrainage</a>
        <a href="{{ route('etudiant.reclamations') }}" class="nav__link">Réclamations</a>
        <a href="{{ route('etudiant.profil') }}" class="nav__link">Profil</a>
      </nav>
    </aside>

    <main class="main">
      <header class="welcome">
        <p class="welcome__small">Bienvenue!!!</p>
        <h1 class="welcome__name">{{ $utilisateur->nom }}</h1>
      </header>

      <!-- BOUTON VIDER LE PANIER -->
    <div style="display: flex; justify-content: flex-end; padding: 0 1.5rem; margin-top: 0.5rem;">
      <form action="{{ route('etudiant.panier.vider') }}" method="POST">
        @csrf
        <button type="submit" id="clear-cart-btn" class="btn" style="background: var(--beige); font-size: 11px;">Vider le panier</button>
      </form>
    </div> 

      <!-- ONGLETS-->
      <div class="tabs" role="tablist">
        <button class="tab is-active" type="button" data-cat="menu">Menu du jour</button>
        @foreach ($categories as $categorie)
          <button class="tab" type="button" data-cat="{{ \Illuminate\Support\Str::slug($categorie) }}">{{ $categorie }}</button>
        @endforeach
      </div>

      <section class="plats">
        @forelse ($plats as $index => $plat)
          @php
            $categorieSlug = \Illuminate\Support\Str::slug($plat->categorie ?? 'autre');
            $categoriesPlat = $categorieSlug.($plat->plat_du_jour ? ' menu' : '');
          @endphp
          <article class="plat {{ $index % 2 === 0 ? 'plat--left' : 'plat--right' }}" data-cat="{{ $categoriesPlat }}">
            @if ($plat->image_url)
              <img class="plat__img" src="{{ $plat->image_url }}" alt="{{ $plat->nom }}">
            @endif
            <div class="plat__info">
              <p class="plat__cat">{{ $plat->categorie }}</p>
              <h2 class="plat__name">{{ $plat->nom }}</h2>
              <p class="plat__price">{{ number_format($plat->prix, 0, ',', ' ') }}F</p>
            </div>
            <button type="button" class="add-to-cart-btn" data-plat-id="{{ $plat->id_plat }}" aria-label="Ajouter {{ $plat->nom }} au panier">+</button>
          </article>
        @empty
          <p>Aucun plat n’est actuellement disponible.</p>
        @endforelse
      </section>
    </main>
  </div>

  <script>
    var onglets = document.querySelectorAll(".tab");
    var plats = document.querySelectorAll(".plat");

    // Affiche seulement les plats dont data-cat contient la catégorie choisie
    function filtrer(cat) {
      plats.forEach(function (p) {
        p.hidden = p.dataset.cat.split(" ").indexOf(cat) === -1;
      });
    }

    onglets.forEach(function (onglet) {
      onglet.addEventListener("click", function () {
        onglets.forEach(function (o) { o.classList.remove("is-active"); });
        onglet.classList.add("is-active");
        filtrer(onglet.dataset.cat);
      });
    });

    var badgePanier = document.getElementById("cart-badge");
    var jetonCsrf = document.querySelector('meta[name="csrf-token"]').content;
    document.querySelectorAll(".add-to-cart-btn").forEach(function (bouton) {
      bouton.addEventListener("click", async function () {
        bouton.disabled = true;
        try {
          var reponse = await fetch("{{ route('commande.ajouter') }}", {
            method: "POST",
            headers: {
              "Accept": "application/json",
              "Content-Type": "application/json",
              "X-CSRF-TOKEN": jetonCsrf
            },
            body: JSON.stringify({ plat_id: bouton.dataset.platId })
          });
          var resultat = await reponse.json();
          if (!reponse.ok) {
            throw new Error(resultat.message || "Impossible d’ajouter ce plat au panier.");
          }
          badgePanier.textContent = resultat.nombre_articles;
        } catch (erreur) {
          alert(erreur.message);
        } finally {
          bouton.disabled = false;
        }
      });
    });

    filtrer("menu");   // au chargement : "Menu du jour"
  </script>
</body>
</html>