<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mon Miam Miam – Espace Étudiants</title>
  <!-- Police serif utilisée dans la maquette (à remplacer si tu utilises une autre police dans Figma) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/etudiant/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/etudiant/Animations.css') }}">
</head>
<body>
  <div class="page">

    <!-- ========== BARRE LATÉRALE (menu noir à gauche) ========== -->
   <!-- ========== BARRE LATÉRALE (menu noir à gauche) ========== -->
    <aside class="sidebar">
      
      <!-- En-tête Logo bien fermé -->
      <div class="logo">
        <img src="{{ asset('images/Logo.png') }}" alt="Logo" class="logo__badge">
        <span class="logo__text">MON <em>MIAM</em> MIAM</span>
      </div>

      <!-- Titre de section -->
      <p class="sidebar__title">Espace Étudiants</p>

      <!-- Navigation réalignée avec tous les liens -->
      <nav class="nav">
        <a href="{{ route('etudiant.index') }}" class="nav__link is-active">Tableau de Bord</a>
        <a href="{{ route('etudiant.commander') }}" class="nav__link">Commander</a>
        <a href="{{ route('etudiant.commandes') }}" class="nav__link">Mes commandes</a>
        <a href="{{ route('etudiant.panier') }}" class="nav__link">Panier</a>
        <a href="{{ route('etudiant.fidelite') }}" class="nav__link">Fidélité</a>
        <a href="{{ route('etudiant.parrainage') }}" class="nav__link">Parrainage</a>
        <a href="{{ route('etudiant.reclamations') }}" class="nav__link">Réclamations</a>
        <a href="{{ route('etudiant.profil') }}" class="nav__link">Profil</a>
      </nav>
    </aside>

    <!-- ========== CONTENU PRINCIPAL ========== -->
    <main class="main">

      <!-- Message de bienvenue -->
      <header class="welcome">
        <p class="welcome__small">Bienvenue!!!</p>
        <h1 class="welcome__name">{{ $utilisateur->nom }}</h1>
      </header>
      @if (session('success'))
        <p role="status">{{ session('success') }}</p>
      @endif

      <div class="content">

        <!-- Rangée 1 : 3 cartes (points / commande / parrainage) -->
        <section class="top-cards">

          <!-- Carte points de fidélité (fond noir) -->
          <article class="card card--dark points">
            <p class="points__label">Mes points</p>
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

          <!-- Carte parrainage -->
          <article class="card referral">
            <h2 class="referral__title">Parrainer un ami</h2>
            <div class="referral__code">{{ $utilisateur->code_parrainage ?: 'Code non attribué' }}</div>
            <p class="referral__info">{{ $filleuls->count() }} filleul(s) parrainé(s), dont {{ $filleuls->where('recompense_obtenue', 1)->count() }} récompensé(s)</p>
          </article>
        </section>

        <!-- Rangée 2 : menu du jour + promotions -->
        <section class="middle">

          <div class="menu">
            <h2 class="section-title">Menu du jour</h2>
            <div class="menu__box">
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
            </div>
          </div>

          <div class="promos">
            <div class="section-head">
              <h2 class="section-title">Promotions</h2>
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
          </div>
        </section>

        <!-- Rangée 3 : événements + dernières commandes -->
        <section class="bottom">

          <div class="events">
            <div class="section-head">
              <h2 class="section-title">Événements</h2>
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
            </ul>
          </div>

          <div class="orders">
            <div class="section-head">
              <h2 class="section-title">Dernières commandes</h2>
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
            </ul>
          </div>
        </section>

      </div>
    </main>
  </div>
</body>
</html>