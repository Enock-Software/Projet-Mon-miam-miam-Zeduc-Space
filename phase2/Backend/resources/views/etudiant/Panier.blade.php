<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mon Miam Miam – Panier</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/etudiant/Panier.css') }}">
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

      @if (session('success'))
        <p role="status">{{ session('success') }}</p>
      @endif
      @if (session('error'))
        <p role="alert">{{ session('error') }}</p>
      @endif
      @if ($errors->any())
        <p role="alert">{{ $errors->first() }}</p>
      @endif

      <section class="cart">
        <div id="cart-items-container">
          @php($total = 0)
          @forelse ($articles as $id => $article)
            @if ($article['plat'])
              @php($ligne = $article['plat']->prix * $article['quantite'])
              @php($total += $ligne)
              <article class="item">
                <h2 class="item__name">{{ $article['plat']->nom }}</h2>
                <p class="item__price">{{ number_format($article['plat']->prix, 0, ',', ' ') }} F l’unité</p>
                <form class="qty" action="{{ route('etudiant.panier.modifier') }}" method="POST">
                  @csrf
                  <input type="hidden" name="plat_id" value="{{ $id }}">
                  <label for="quantite-{{ $id }}">Quantité</label>
                  <input id="quantite-{{ $id }}" name="quantite" type="number" min="0" max="99" value="{{ $article['quantite'] }}">
                  <button type="submit" aria-label="Mettre à jour la quantité de {{ $article['plat']->nom }}">✓</button>
                </form>
                <form action="{{ route('etudiant.panier.retirer', $id) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  <button type="submit">Retirer</button>
                </form>
                <p class="item__total">{{ number_format($ligne, 0, ',', ' ') }} F</p>
              </article>
            @endif
          @empty
            <p>Votre panier est vide.</p>
          @endforelse
          @if ($articles->isNotEmpty() && $articles->every(fn ($article) => !$article['plat']))
            <p>Les plats présents dans votre panier ne sont plus disponibles.</p>
          @endif
        </div>

        <article class="summary">
          <p class="points-opt">Mes points fidélité : <b>{{ $utilisateur->points_fidelite }} points</b></p>
          <p class="line line--total"><span>Total</span><b>{{ number_format($total, 0, ',', ' ') }} F</b></p>
          <p class="line line--red">{{ $pointsPourReduction }} points donnent droit à une réduction de {{ number_format($montantReduction, 0, ',', ' ') }} F.</p>
          <div class="actions">
            @if ($total > 0)
              <a class="pill pill--primary" href="{{ route('etudiant.paiement') }}">Passer au paiement</a>
            @endif
            <a class="pill pill--ghost" href="{{ route('etudiant.commander') }}">Continuer mes achats</a>
          </div>
        </article>
      </section>
    </main>
  </div>
</body>
</html>
