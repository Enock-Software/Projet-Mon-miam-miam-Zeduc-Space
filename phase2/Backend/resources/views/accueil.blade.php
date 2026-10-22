<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mon Miam Miam - Accueil</title>
  <link rel="stylesheet" href="{{ asset('css/accueil.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..700;1,400..700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

  <div class="container">
    <!-- Header -->
    <header class="navbar">
      <div class="logo-container">
        <a href="{{ route('accueil') }}">
          <img src="{{ asset('images/Logo.png') }}" alt="Logo Zeduc-Sp@ce" class="logo">
        </a>
        <span class="brand-name">Mon <span class="highlight">Miam</span> Miam</span>
      </div>
      <nav class="nav-links">
        <a href="{{ route('accueil') }}" class="active">Accueil</a>
        <a href="{{ route('menu.index') }}">Menu</a>
        <a href="#">About</a>
      </nav>
      <div class="nav-actions">
        <a href="{{ route('menu.index') }}">
          <button class="btn btn-black">Commander</button>
        </a>
        
        @if(session('user_nom'))
          <span style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 600; color: #333; align-self: center;">
            Bienvenue, {{ session('user_nom') }}
          </span>
        @else
          <a href="{{ route('connexion') }}">
            <button class="btn btn-gold">Connexion</button>
          </a>
        @endif
      </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-section">
      <div class="hero-left">
        <div class="section-tag">
          <span class="dash"></span> ZEDUC-SP@CE &rsaquo; ESPACE ÉTUDIANT <span class="dash"></span>
        </div>
        <h1 class="hero-title">
          Commandez,<br>
          <span class="highlight-italic">savourez,</span><br>
          cumulez.
        </h1>
        <p class="hero-description">
          <span class="brand-link">ZeDuc@Space</span>, votre restaurant pas cher vous présente <span class="highlight-inline">Mon Miam Miam</span> : promotions, menu du jour et événements en un coup d'œil. Étudiants, personnel ou visiteurs - connectez-vous pour commander et cumuler des points.
        </p>
      </div>

      <div class="hero-right">
        @if($platDuJour)
          <div class="dish-card-featured" @if(!empty($platDuJour->image)) style="background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.7)), url('{{ asset('images/' . basename($platDuJour->image)) }}'); background-size: cover; background-position: center;" @endif>
            <div class="featured-badge">PLAT DU JOUR</div>
            <div class="featured-content">
              <h2 class="featured-title">{{ $platDuJour->nom }}</h2>
              <p class="featured-subtitle">{{ $platDuJour->description }}</p>
              <div class="featured-price">{{ number_format($platDuJour->prix, 0, ',', ' ') }} F</div>
              <form action="{{ route('commande.ajouter') }}" method="POST">
                @csrf
                <input type="hidden" name="plat_id" value="{{ $platDuJour->id_plat ?? $platDuJour->id }}">
                <button type="submit" class="btn-add">+ Ajouter</button>
              </form>
            </div>
          </div>
        @else
          <div class="dish-card-featured" style="background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.7)), url('{{ asset('images/poulet-dg.jpeg') }}'); background-size: cover; background-position: center;">
            <div class="featured-badge">PLAT DU JOUR</div>
            <div class="featured-content">
              <h2 class="featured-title">Poulet DG</h2>
              <p class="featured-subtitle">Riz, plantain mûr, légumes de saison</p>
              <div class="featured-price">2 000 F</div>
              <button class="btn-add">+ Ajouter</button>
            </div>
          </div>
        @endif
      </div>
    </section>

    <!-- Menu du Jour -->
    <section class="menu-section">
      <div class="section-header">
        <div>
          <div class="section-tag-sall">
            <span class="dash"></span> MENU DU JOUR <span class="dash"></span>
          </div>
          <h2 class="section-title">Aujourd'hui au menu</h2>
        </div>
        <a href="{{ route('menu.index') }}" class="see-all">Tout voir &rarr;</a>
      </div>

      <div class="menu-list">
        @forelse($menuDuJour as $item)
          <div class="menu-card">
            <div class="menu-card-info">
              <span class="badge">{{ strtoupper($item->categorie ?? 'PLAT') }}</span>
              <h3>{{ $item->nom }}</h3>
              <p>{{ $item->description }}</p>
              <div class="price-action">
                <span class="price">{{ number_format($item->prix, 0, ',', ' ') }} F</span>
                @if($item->disponible ?? true)
                  <form action="{{ route('commande.ajouter') }}" method="POST" style="display:inline;">
                    @csrf
                    <input type="hidden" name="plat_id" value="{{ $item->id_plat ?? $item->id }}">
                    <button type="submit" class="btn-circle">+</button>
                  </form>
                @else
                  <span class="btn-unavailable">Indisponible</span>
                @endif
              </div>
            </div>
            <div class="menu-card-img" style="background-image: url('{{ asset('images/' . basename($item->image ?? 'ndole.jpeg')) }}');"></div>
          </div>
        @empty
          <div class="menu-card">
            <div class="menu-card-info">
              <span class="badge">PLAT</span>
              <h3>Ndolé</h3>
              <p>Arachides, crevettes, bœuf, plantain</p>
              <div class="price-action">
                <span class="price">1 000 F</span>
                <button class="btn-circle">+</button>
              </div>
            </div>
            <div class="menu-card-img" style="background-image: url('{{ asset('images/ndole.jpeg') }}');"></div>
          </div>
        @endforelse
      </div>
    </section>

    <!-- Section Promotions -->
    <section class="promo-section">
      <div class="section-header center-header">
        <div>
          <div class="section-tag-small center">
            <span class="dash"></span> PROMOTIONS <span class="dash"></span>
          </div>
          <h2 class="section-title">Les offres du moment</h2>
        </div>
        <a href="{{ route('promos.index') }}" class="see-all promo-see-all">Tout voir</a>
      </div>

      <div class="promo-cards">
        @forelse($promotions as $promo)
          <div class="promo-card">
            <div class="promo-badge">{{ $promo->reduction_valeur ?? '-20%' }}</div>
            <h3>{{ $promo->titre }}</h3>
            <p>{{ $promo->description }}</p>
            <span class="promo-date">{{ $promo->date_expiration ?? '' }}</span>
          </div>
        @empty
          <div class="promo-card">
            <div class="promo-badge">-20 %</div>
            <h3>Happy Hour Étudiant</h3>
            <p>Sur tous les plats entre 14h et 17h.</p>
            <span class="promo-date">Jusqu'au 15 oct.</span>
          </div>
          <div class="promo-card">
            <div class="promo-badge">-15 %</div>
            <h3>Menu Duo</h3>
            <p>Deux plats + deux boissons à partager.</p>
            <span class="promo-date">Jusqu'au 31 oct.</span>
          </div>
        @endforelse
      </div>
    </section>

    <!-- Section Événements -->
    <section class="events-section">
      <div class="section-tag-small">
        <span class="dash"></span> ÉVÉNEMENTS <span class="dash"></span>
      </div>
      <h2 class="section-title">Sur la terrasse</h2>

      <div class="events-list">
        @forelse($evenements as $evt)
          <div class="event-item">
            <div class="event-date">
              <span class="day">{{ \Carbon\Carbon::parse($evt->date_event ?? now())->format('d') }}</span>
              <span class="month">{{ strtoupper(\Carbon\Carbon::parse($evt->date_event ?? now())->translatedFormat('M')) }}</span>
            </div>
            <div class="event-details">
              <h4>{{ $evt->titre }}</h4>
              <p>{{ $evt->lieu ?? 'Terrasse' }}</p>
            </div>
            <div class="event-time">{{ \Carbon\Carbon::parse($evt->date_event ?? now())->format('H\hi') }}</div>
          </div>
        @empty
          <div class="event-item">
            <div class="event-date">
              <span class="day">12</span>
              <span class="month">OCT</span>
            </div>
            <div class="event-details">
              <h4>Soirée Champions League</h4>
              <p>Terrasse &ndash; Écran Géant</p>
            </div>
            <div class="event-time">20h00</div>
          </div>
        @endforelse
      </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
      <div class="footer-content">
        <a href="{{ route('accueil') }}">
          <img src="{{ asset('images/Logo.png') }}" alt="Logo Zeduc-Sp@ce" class="logo">
        </a>
        <span class="brand-name">Mon <span class="highlight">Miam</span> Miam</span>
        <p class="footer-sub">Restaurant Zeduc-Sp@ce - Résidence La Terrasse</p>
      </div>
    </footer>
  </div>

</body>
</html>