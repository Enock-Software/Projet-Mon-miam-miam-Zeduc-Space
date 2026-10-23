<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menu - Mon Miam Miam</title>
  <link rel="stylesheet" href="{{ asset('css/accueil.css') }}">
</head>
<body>
  <main class="container">
    <header class="navbar">
      <a href="{{ route('accueil') }}">Mon Miam Miam</a>
      <nav class="nav-links">
        <a href="{{ route('accueil') }}">Accueil</a>
        <a href="{{ route('promos.index') }}">Promotions et événements</a>
      </nav>
      <a href="{{ route('etudiant.commander') }}">Commander</a>
    </header>
    <section class="menu-section">
      <h1 class="section-title">Notre menu</h1>
      <div class="menu-list">
        @forelse ($plats as $plat)
          <article class="menu-card">
            <div class="menu-card-info">
              <span class="badge">{{ strtoupper($plat->categorie ?? 'PLAT') }}</span>
              <h2>{{ $plat->nom }}</h2>
              <p>{{ $plat->description }}</p>
              <div class="price-action">
                <span class="price">{{ number_format($plat->prix, 0, ',', ' ') }} F</span>
                <a class="btn-circle" href="{{ route('etudiant.commander') }}" aria-label="Commander {{ $plat->nom }}">+</a>
              </div>
            </div>
            @if ($plat->image_url)
              <div class="menu-card-img" style="background-image: url('{{ $plat->image_url }}');"></div>
            @endif
          </article>
        @empty
          <p>Aucun plat disponible pour le moment.</p>
        @endforelse
      </div>
    </section>
  </main>
</body>
</html>
