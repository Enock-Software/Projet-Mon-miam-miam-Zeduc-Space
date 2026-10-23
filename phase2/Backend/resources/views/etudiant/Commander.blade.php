<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
<<<<<<< HEAD
  <meta name="csrf-token" content="{{ csrf_token() }}">
=======
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
  <title>Mon Miam Miam – Commander</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
  <!-- 1) styles communs (sidebar...)  2) styles propres à cette page -->
  {{-- asset() génère le bon chemin vers les fichiers placés dans le dossier public/ de Laravel. --}}
<<<<<<< HEAD
  <link rel="stylesheet" href="{{ asset('css/etudiant/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/etudiant/Commander.css') }}">
  <link rel="stylesheet" href="{{ asset('css/etudiant/Animations.css') }}">
=======
  <link rel="stylesheet" href="{{ asset('styles/style.css') }}">
  <link rel="stylesheet" href="{{ asset('styles/commander.css') }}">
  <link rel="stylesheet" href="{{ asset('styles/animations.css') }}">
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
   </head>
<body>
  <div class="page">

    <!-- ========== SIDEBAR ========== -->
    <aside class="sidebar">
      <div class="logo">
<<<<<<< HEAD
        <img class="logo__badge" src="{{ asset('images/Logo.png') }}" alt="">
=======
        <img class="logo__badge" src="{{ asset('assets/logo.png') }}" alt="">
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
        <span class="logo__text">Mon <em>Miam</em> Miam</span>
      </div>
      <p class="sidebar__title">Espace Étudiants</p>
      <nav class="nav">
<<<<<<< HEAD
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
=======
        <a href="index.html" class="nav__link">Tableau de Bord</a>
        <a href="commander.html" class="nav__link is-active">Commander</a>
        <a href="Mes_commandes.html" class="nav__link">Mes commandes</a>
        <a href="Panier.html" class="nav__link" id="cart-nav-link">
            Panier <span class="cart-badge" id="cart-badge">0</span>
        </a>
        <a href="Fidelite.html" class="nav__link">Fidélité</a>
        <a href="Parrainage.html" class="nav__link">Parrainage</a>
        <a href="Reclamations.html" class="nav__link">Réclamations</a>
        <a href="Profil.html" class="nav__link">Profil</a>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
      </nav>
    </aside>

    <main class="main">
      <header class="welcome">
        <p class="welcome__small">Bienvenue!!!</p>
<<<<<<< HEAD
        <h1 class="welcome__name">{{ $utilisateur->nom }}</h1>
=======
        <h1 class="welcome__name">Britanny</h1>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
      </header>

      <!-- BOUTON VIDER LE PANIER -->
    <div style="display: flex; justify-content: flex-end; padding: 0 1.5rem; margin-top: 0.5rem;">
<<<<<<< HEAD
      <form action="{{ route('etudiant.panier.vider') }}" method="POST">
        @csrf
        <button type="submit" id="clear-cart-btn" class="btn" style="background: var(--beige); font-size: 11px;">Vider le panier</button>
      </form>
=======
      <button type="button" id="clear-cart-btn" class="btn" style="background: var(--beige); font-size: 11px;">Vider le panier</button>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
    </div> 

      <!-- ONGLETS-->
      <div class="tabs" role="tablist">
        <button class="tab is-active" type="button" data-cat="menu">Menu du jour</button>
<<<<<<< HEAD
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
=======
        <button class="tab" type="button" data-cat="entree">Entrée</button>
        <button class="tab" type="button" data-cat="plat">Plat</button>
        <button class="tab" type="button" data-cat="dessert">Dessert</button>
        <button class="tab" type="button" data-cat="boisson">Boisson</button>
      </div>

      <section class="plats">

          <article class="plat plat--left" data-cat="plat menu">
            <img class="plat__img" src="{{ asset('assets/ndole.png') }}" alt="Ndolè">
            <div class="plat__info">
              <p class="plat__cat">Plat</p>
              <h2 class="plat__name">Ndolè</h2>
              <p class="plat__price">1000F</p>
            </div>
            <button type="button" class="add-to-cart-btn" aria-label="Ajouter au panier">+</button>
          </article>

          <article class="plat plat--right" data-cat="plat menu">
            <img class="plat__img" src="{{ asset('assets/poulet_dg.png') }}" alt="Poulet DG">
            <div class="plat__info">
              <p class="plat__cat">Plat</p>
              <h2 class="plat__name">Poulet DG</h2>
              <p class="plat__price">2000F</p>
            </div>
            <button type="button" class="add-to-cart-btn" aria-label="Ajouter au panier">+</button>
          </article>

          <article class="plat plat--left" data-cat="plat">
            <img class="plat__img" src="{{ asset('assets/poisson.png') }}" alt="Poisson braisé">
            <div class="plat__info">
              <p class="plat__cat">Plat</p>
              <h2 class="plat__name">Poisson braisé</h2>
              <p class="plat__price">2500F</p>
            </div>
            <button type="button" class="add-to-cart-btn" aria-label="Ajouter au panier">+</button>
          </article>

          <article class="plat plat--right" data-cat="plat">
            <img class="plat__img" src="{{ asset('assets/riz.png') }}" alt="Riz sauté">
            <div class="plat__info">
              <p class="plat__cat">Plat</p>
              <h2 class="plat__name">Riz sauté</h2>
              <p class="plat__price">1000F</p>
            </div>
            <button type="button" class="add-to-cart-btn" aria-label="Ajouter au panier">+</button>
          </article>

          <article class="plat plat--left" data-cat="dessert">
            <img class="plat__img" src="{{ asset('assets/pili.png') }}" alt="Pili de viande">
            <div class="plat__info">
              <p class="plat__cat">Dessert</p>
              <h2 class="plat__name">Pili de viande</h2>
              <p class="plat__price">500F</p>
            </div>
            <button type="button" class="add-to-cart-btn" aria-label="Ajouter au panier">+</button>
          </article>

          <article class="plat plat--right" data-cat="dessert">
            <img class="plat__img" src="{{ asset('assets/cake.png') }}" alt="Cake à l'orange">
            <div class="plat__info">
              <p class="plat__cat">Dessert</p>
              <h2 class="plat__name">Cake à l'orange</h2>
              <p class="plat__price">500F</p>
            </div>
            <button type="button" class="add-to-cart-btn" aria-label="Ajouter au panier">+</button>
          </article>

          <article class="plat plat--left" data-cat="dessert">
            <img class="plat__img" src="{{ asset('assets/crepe.png') }}" alt="Crêpes">
            <div class="plat__info">
              <p class="plat__cat">Dessert</p>
              <h2 class="plat__name">Crêpes</h2>
              <p class="plat__price">600F</p>
            </div>
            <button type="button" class="add-to-cart-btn" aria-label="Ajouter au panier">+</button>
          </article>

          <article class="plat plat--right" data-cat="dessert">
            <img class="plat__img" src="{{ asset('assets/tarte.png') }}" alt="Tarte au pomme">
            <div class="plat__info">        
              <p class="plat__cat">Dessert</p>
              <h2 class="plat__name">Tarte au pomme</h2>
              <p class="plat__price">1000F</p>
            </div>
            <button type="button" class="add-to-cart-btn" aria-label="Ajouter au panier">+</button>
          </article>

          <article class="plat plat--right" data-cat="entree">
            <img class="plat__img" src="{{ asset('assets/avocat.png') }}" alt="Salade d'avocat">
            <div class="plat__info">
              <p class="plat__cat">Entrée</p>
              <h2 class="plat__name">Salade d'avocat</h2>
              <p class="plat__price">500F</p>
            </div>
            <button type="button" class="add-to-cart-btn" aria-label="Ajouter au panier">+</button>
          </article>

          <article class="plat plat--left" data-cat="entree menu">
            <img class="plat__img" src="{{ asset('assets/macedoine.png') }}" alt="Salade de maïs">
            <div class="plat__info">
              <p class="plat__cat">Entrée</p>
              <h2 class="plat__name">Salade de maïs</h2>
              <p class="plat__price">1000F</p>
            </div>
            <button type="button" class="add-to-cart-btn" aria-label="Ajouter au panier">+</button>
          </article>

          <article class="plat plat--right" data-cat="entree">
            <img class="plat__img" src="{{ asset('assets/fruit.png') }}" alt="Salade de fruit">
            <div class="plat__info">
              <p class="plat__cat">Entrée</p>
              <h2 class="plat__name">Salade de fruit</h2>
              <p class="plat__price">1000F</p>
            </div>
            <button type="button" class="add-to-cart-btn" aria-label="Ajouter au panier">+</button>
          </article>

          <article class="plat plat--right" data-cat="boisson">
            <img class="plat__img" src="{{ asset('assets/ananas.png') }}" alt="Jus d'ananas">
            <div class="plat__info">
              <p class="plat__cat">Boisson</p>
              <h2 class="plat__name">Jus d'ananas</h2>
              <p class="plat__price">600F</p>
            </div>
            <button type="button" class="add-to-cart-btn" aria-label="Ajouter au panier">+</button>
          </article>

          <article class="plat plat--left" data-cat="boisson menu">
            <img class="plat__img" src="{{ asset('assets/bissap.png') }}" alt="Jus de Bissap">
            <div class="plat__info">
              <p class="plat__cat">Boisson</p>
              <h2 class="plat__name">Jus de Bissap</h2>
              <p class="plat__price">500F</p>
            </div>
            <button type="button" class="add-to-cart-btn" aria-label="Ajouter au panier">+</button>
          </article>

          <article class="plat plat--right" data-cat="boisson">
            <img class="plat__img" src="{{ asset('assets/yaourt.png') }}" alt="Yaourt">
            <div class="plat__info">
              <p class="plat__cat">Boisson</p>
              <h2 class="plat__name">Yaourt</h2>
              <p class="plat__price">300F</p>
            </div>
            <button type="button" class="add-to-cart-btn" aria-label="Ajouter au panier">+</button>
          </article>

          <article class="plat plat--left" data-cat="boisson">
            <img class="plat__img" src="{{ asset('assets/mangue.png') }}" alt="Jus de mangue">
            <div class="plat__info">
              <p class="plat__cat">Boisson</p>
              <h2 class="plat__name">Jus de mangue</h2>
              <p class="plat__price">600F</p>
            </div>
            <button type="button" class="add-to-cart-btn" aria-label="Ajouter au panier">+</button>
          </article>

>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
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

<<<<<<< HEAD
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
=======
    filtrer("menu");   // au chargement : "Menu du jour"
  </script>
  <script src="{{ asset('scripts/script.js') }}"></script>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
</body>
</html>