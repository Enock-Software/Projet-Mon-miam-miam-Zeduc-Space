<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mon Miam Miam – Espace Étudiants</title>
  <!-- Police serif utilisée dans la maquette (à remplacer si tu utilises une autre police dans Figma) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
<<<<<<< HEAD
  <link rel="stylesheet" href="{{ asset('css/etudiant/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/etudiant/Animations.css') }}">
=======
  <link rel="stylesheet" href="styles/style.css">
  <link rel="stylesheet" href="styles/animations.css">
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
</head>
<body>
  <div class="page">

    <!-- ========== BARRE LATÉRALE (menu noir à gauche) ========== -->
   <!-- ========== BARRE LATÉRALE (menu noir à gauche) ========== -->
    <aside class="sidebar">
      
      <!-- En-tête Logo bien fermé -->
      <div class="logo">
<<<<<<< HEAD
        <img src="{{ asset('images/Logo.png') }}" alt="Logo" class="logo__badge">
=======
        <!-- Remplacez le src par le chemin vers votre image de logo (ex: assets/logo.png) -->
        <img src="assets/logo.png" alt="Logo" class="logo__badge">
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
        <span class="logo__text">MON <em>MIAM</em> MIAM</span>
      </div>

      <!-- Titre de section -->
      <p class="sidebar__title">Espace Étudiants</p>

      <!-- Navigation réalignée avec tous les liens -->
      <nav class="nav">
<<<<<<< HEAD
        <a href="{{ route('etudiant.index') }}" class="nav__link is-active">Tableau de Bord</a>
        <a href="{{ route('etudiant.commander') }}" class="nav__link">Commander</a>
        <a href="{{ route('etudiant.commandes') }}" class="nav__link">Mes commandes</a>
        <a href="{{ route('etudiant.panier') }}" class="nav__link">Panier</a>
        <a href="{{ route('etudiant.fidelite') }}" class="nav__link">Fidélité</a>
        <a href="{{ route('etudiant.parrainage') }}" class="nav__link">Parrainage</a>
        <a href="{{ route('etudiant.reclamations') }}" class="nav__link">Réclamations</a>
        <a href="{{ route('etudiant.profil') }}" class="nav__link">Profil</a>
=======
        <a href="index.html" class="nav__link is-active">Tableau de Bord</a>
        <a href="Commander.html" class="nav__link">Commander</a>
        <a href="Mes_commandes.html" class="nav__link">Mes commandes</a>
        <a href="Panier.html" class="nav__link">Panier</a>
        <a href="Fidelite.html" class="nav__link">Fidélité</a>
        <a href="Parrainage.html" class="nav__link">Parrainage</a>
        <a href="Reclamations.html" class="nav__link">Réclamations</a>
        <a href="Profil.html" class="nav__link">Profil</a>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
      </nav>
    </aside>

    <!-- ========== CONTENU PRINCIPAL ========== -->
    <main class="main">

      <!-- Message de bienvenue -->
      <header class="welcome">
        <p class="welcome__small">Bienvenue!!!</p>
<<<<<<< HEAD
        <h1 class="welcome__name">{{ $utilisateur->nom }}</h1>
      </header>
      @if (session('success'))
        <p role="status">{{ session('success') }}</p>
      @endif
=======
        <h1 class="welcome__name">Britanny</h1>
      </header>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027

      <div class="content">

        <!-- Rangée 1 : 3 cartes (points / commande / parrainage) -->
        <section class="top-cards">

          <!-- Carte points de fidélité (fond noir) -->
          <article class="card card--dark points">
            <p class="points__label">Mes points</p>
<<<<<<< HEAD
            <p class="points__value">{{ $utilisateur->points_fidelite }} points</p>
            <!-- Barre de progression : modifier --progress pour changer le remplissage -->
            <div class="progress" style="--progress: {{ $progressionPoints }}%"><span></span></div>
            <p class="points__hint">{{ $pointsRestants }} points avant une réduction de {{ number_format($montantReduction, 0, ',', ' ') }}F</p>
          </article>

          <!-- Carte commande en cours -->
          @if ($commandeEnCours)
          <article class="card order">
            <div class="order__head">
              <p class="order__id">Commande n° {{ $commandeEnCours->id_commande }}</p>
              <span class="badge">{{ ucfirst(str_replace('_', ' ', $commandeEnCours->statut)) }}</span>
            </div>
            <p class="order__items">{{ $commandeEnCours->plats->pluck('nom')->join(', ') }}</p>
            <p class="order__price">{{ number_format($commandeEnCours->montant_total, 0, ',', ' ') }}F</p>
            <a href="{{ route('etudiant.commandes') }}" class="btn btn--soft">Suivre ma commande</a>
          </article>
          @else
          <article class="card order">
            <div class="order__head"><p class="order__id">Aucune commande en cours</p></div>
            <a href="{{ route('etudiant.commander') }}" class="btn btn--soft">Découvrir le menu</a>
          </article>
          @endif
=======
            <p class="points__value">1240 points</p>
            <!-- Barre de progression : modifier --progress pour changer le remplissage -->
            <div class="progress" style="--progress: 85%"><span></span></div>
            <p class="points__hint">260 points avant un dessert offert</p>
          </article>

          <!-- Carte commande en cours -->
          <article class="card order">
            <div class="order__head">
              <p class="order__id">Commande n° 214</p>
              <span class="badge">En cours</span>
            </div>
            <p class="order__items">Poulet DG, top pamplemousse</p>
            <p class="order__price">3000F</p>
            <a href="Mes_commandes.html" class="btn btn--soft">Suivre ma commande</a>
          </article>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027

          <!-- Carte parrainage -->
          <article class="card referral">
            <h2 class="referral__title">Parrainer un ami</h2>
<<<<<<< HEAD
            <div class="referral__code">{{ $utilisateur->code_parrainage ?: 'Code non attribué' }}</div>
            <p class="referral__info">{{ $filleuls->count() }} filleul(s) parrainé(s), dont {{ $filleuls->where('recompense_obtenue', 1)->count() }} récompensé(s)</p>
=======
            <div class="referral__code">Britanny-D45</div>
            <p class="referral__info">2 filleuls = 200 points</p>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
          </article>
        </section>

        <!-- Rangée 2 : menu du jour + promotions -->
        <section class="middle">

          <div class="menu">
            <h2 class="section-title">Menu du jour</h2>
            <div class="menu__box">
<<<<<<< HEAD
              <div class="dishes">
                @forelse ($platsDuJour as $index => $plat)
                  <article class="dish">
                    @if ($plat->image_url)
                      <img class="dish__img {{ $index ? 'dish__img--'.($index + 1) : '' }}" src="{{ $plat->image_url }}" alt="{{ $plat->nom }}">
                    @endif
                    <p class="dish__name">{{ $plat->nom }}</p>
                    <p class="dish__price">{{ number_format($plat->prix, 0, ',', ' ') }}F</p>
                  </article>
                @empty
                  <p>Aucun plat du jour n’est défini pour le moment.</p>
                @endforelse
              </div>
              <a href="{{ route('etudiant.commander') }}" class="btn btn--gold menu__cta">Commander</a>
=======
              <!-- Les 3 plats : remplace .dish__img par une vraie <img> -->
              <div class="dishes">
                <article class="dish">
                  <img class="dish__img" src="assets/ndole.png" alt="Ndolè">
                  <p class="dish__name">Ndolè</p>
                  <p class="dish__price">1000F</p>
                </article>
                <article class="dish">
                  <img class="dish__img dish__img--2" src="assets/beignets.png" alt="Beingnets">
                  <p class="dish__name">Beignets</p>
                  <p class="dish__price">500F</p>
                </article>
                <article class="dish">
                  <img class="dish__img dish__img--3" src="assets/bissap.png" alt="Bissap">
                  <p class="dish__name">Bissap</p>
                  <p class="dish__price">800F</p>
                </article>
              </div>
              <a href="Commander.html" class="btn btn--gold menu__cta">Commander</a>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
            </div>
          </div>

          <div class="promos">
            <div class="section-head">
              <h2 class="section-title">Promotions</h2>
<<<<<<< HEAD
              <a href="{{ route('promos.index') }}" class="see-all">Tout voir</a>
            </div>

            @forelse ($promotions as $promotion)
              <article class="promo">
                <span class="promo__tag">Offre</span>
                <p class="promo__title">{{ $promotion->titre }}</p>
                <p class="promo__sub">{{ $promotion->description }}</p>
              </article>
            @empty
              <p>Aucune promotion active.</p>
            @endforelse
=======
              <a href="#" class="see-all">Tout voir</a>
            </div>

            <article class="promo">
              <span class="promo__tag">-20%</span>
              <p class="promo__title">Happy hour étudiant</p>
              <p class="promo__sub">14h-16h</p>
            </article>

            <article class="promo">
              <span class="promo__tag">x2</span>
              <p class="promo__title">Points doublés</p>
              <p class="promo__sub">Tous les vendredis</p>
            </article>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
          </div>
        </section>

        <!-- Rangée 3 : événements + dernières commandes -->
        <section class="bottom">

          <div class="events">
            <div class="section-head">
              <h2 class="section-title">Événements</h2>
<<<<<<< HEAD
              <a href="{{ route('promos.index') }}" class="see-all">Tout voir</a>
            </div>
            <ul class="list">
              @forelse ($evenements as $evenement)
                <li class="event">
                  @if ($evenement->date_debut)
                    <span class="date"><strong>{{ \Illuminate\Support\Carbon::parse($evenement->date_debut)->format('d') }}</strong>{{ \Illuminate\Support\Carbon::parse($evenement->date_debut)->format('M') }}</span>
                  @endif
                  <span class="event__name">{{ $evenement->titre }}</span>
                </li>
              @empty
                <li>Aucun événement à venir.</li>
              @endforelse
=======
              <a href="#" class="see-all">Tout voir</a>
            </div>
            <ul class="list">
              <li class="event">
                <span class="date"><strong>30</strong>Oct</span>
                <span class="event__name">Soirée Karaoké</span>
              </li>
              <li class="event">
                <span class="date"><strong>10</strong>Nov</span>
                <span class="event__name">Tournoi de billiard</span>
              </li>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
            </ul>
          </div>

          <div class="orders">
            <div class="section-head">
              <h2 class="section-title">Dernières commandes</h2>
<<<<<<< HEAD
              <a href="{{ route('etudiant.commandes') }}" class="see-all">Tout voir</a>
            </div>
            <ul class="list">
              @forelse ($dernieresCommandes as $commande)
                <li class="order-row">
                  <b>n°{{ $commande->id_commande }}</b>
                  <span>{{ $commande->plats->pluck('nom')->join(', ') }}</span>
                  <em>{{ number_format($commande->montant_total, 0, ',', ' ') }}F</em>
                </li>
              @empty
                <li>Aucune commande enregistrée.</li>
              @endforelse
=======
              <a href="Mes_commandes.html" class="see-all">Tout voir</a>
            </div>
            <ul class="list">
              <li class="order-row"><b>n°213</b><span>ndolè + bissap</span><em>3800F</em></li>
              <li class="order-row"><b>n°208</b><span>Poulet DG</span><em>2000F</em></li>
              <li class="order-row"><b>n°204</b><span>beignets haricots</span><em>500F</em></li>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
            </ul>
          </div>
        </section>

      </div>
    </main>
  </div>
<<<<<<< HEAD
=======
  <script src="scripts/script.js"></script>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
</body>
</html>