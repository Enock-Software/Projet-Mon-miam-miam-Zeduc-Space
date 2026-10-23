<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Promotions et événements - Mon Miam Miam</title>
  <link rel="stylesheet" href="{{ asset('css/accueil.css') }}">
</head>
<body>
  <main class="container">
    <header class="navbar">
      <a href="{{ route('accueil') }}">Mon Miam Miam</a>
      <nav class="nav-links">
        <a href="{{ route('accueil') }}">Accueil</a>
        <a href="{{ route('menu.index') }}">Menu</a>
      </nav>
    </header>
    <section class="promo-section">
      <h1 class="section-title">Promotions et événements à venir</h1>
      <div class="promo-cards">
        @forelse ($offres as $offre)
          <article class="promo-card">
            <div class="promo-badge">{{ $offre->type === 'promotion' ? 'Promotion' : 'Événement' }}</div>
            <h2>{{ $offre->titre }}</h2>
            <p>{{ $offre->description }}</p>
            @if ($offre->date_debut)
              <p class="promo-date">
                Du {{ \Illuminate\Support\Carbon::parse($offre->date_debut)->format('d/m/Y') }}
                au {{ \Illuminate\Support\Carbon::parse($offre->date_fin)->format('d/m/Y') }}
              </p>
            @endif
          </article>
        @empty
          <p>Aucune promotion ni aucun événement à venir.</p>
        @endforelse
      </div>
    </section>
  </main>
</body>
</html>
