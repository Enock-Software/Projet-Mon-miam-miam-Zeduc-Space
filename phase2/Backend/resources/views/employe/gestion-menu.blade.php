<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestion du menu - Mon Miam Miam</title>
  <link rel="stylesheet" href="{{ asset('css/employe/gestion-menu.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..700;1,400..700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

  <div class="app-layout">
    @include('layouts.sidebar-employe')

    <main class="main-content">
      <header class="page-header">
        <h1 class="page-header__title">Gestion du menu</h1>
        <p class="page-header__subtitle">Ce que vous créez ici s'affiche sur la page d'accueil.</p>
      </header>

      <section class="section-block">
        <div class="section-block__header">
          <h2 class="section-title">Plats & boissons</h2>
          <button class="btn btn--gold-sm">+ Ajouter un plat</button>
        </div>

        <div class="card-list">
          @forelse($plats ?? [] as $plat)
            <div class="menu-item">
              <div class="menu-item__info">
                <strong>{{ $plat->nom }}</strong> <span class="muted">&bull; {{ ucfirst($plat->categorie ?? 'Plat') }} &bull; {{ number_format($plat->prix, 0, ',', ' ') }} F</span>
                <p class="desc">{{ $plat->description }}</p>
              </div>
              <div class="menu-item__actions">
                @if($plat->plat_du_jour)
                  <span class="badge badge--black">Au menu du jour</span>
                @else
                  <span class="badge badge--white">Menu du jour</span>
                @endif
                <span class="badge badge--{{ $plat->disponible ? 'gold' : 'red' }}">
                  {{ $plat->disponible ? 'Disponible' : 'Indisponible' }}
                </span>
                <button class="btn-text">Modifier</button>
                <form action="{{ route('plat.delete', $plat->id_plat ?? $plat->id) }}" method="POST" style="display:inline;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-text btn-text--red">Supprimer</button>
                </form>
              </div>
            </div>
          @empty
            <div class="menu-item">
              <div class="menu-item__info">
                <strong>Jus de bissap</strong> <span class="muted">&bull; Boisson &bull; 800 F</span>
                <p class="desc">Fait maison, servi bien frais</p>
              </div>
              <div class="menu-item__actions">
                <span class="badge badge--black">Au menu du jour</span>
                <span class="badge badge--gold">En attente</span>
                <button class="btn-text">Modifier</button>
                <button class="btn-text btn-text--red">Supprimer</button>
              </div>
            </div>
          @endforelse
        </div>
      </section>

      <!-- Promotions -->
      <section class="section-block">
        <h2 class="section-title">Promotions (affichées sur l'accueil)</h2>
        
        <form action="{{ route('promo.store') }}" method="POST" class="form-card">
          @csrf
          <div class="form-row">
            <div><label>BADGE</label><input type="text" name="badge" placeholder="-20 %"></div>
            <div><label>TITRE</label><input type="text" name="titre" required></div>
            <div><label>DESCRIPTION</label><input type="text" name="description" required></div>
            <div><label>VALIDITÉ</label><input type="text" name="validite" placeholder="Jusqu'au 15 oct."></div>
          </div>
          <button type="submit" class="btn btn--gold-sm">Ajouter la promotion</button>
        </form>
      </section>

      <!-- Événements -->
      <section class="section-block">
        <h2 class="section-title">Événements (affichées sur l'accueil)</h2>
        
        <form action="{{ route('evenement.store') }}" method="POST" class="form-card">
          @csrf
          <div class="form-row">
            <div><label>TITRE</label><input type="text" name="titre" required></div>
            <div><label>DATE</label><input type="text" name="date" placeholder="dd/mm/yyyy"></div>
            <div><label>LIEU</label><input type="text" name="lieu" placeholder="Terrasse"></div>
            <div><label>HEURE</label><input type="text" name="heure" placeholder="20h00"></div>
          </div>
          <button type="submit" class="btn btn--gold-sm">Ajouter l'événement</button>
        </form>
      </section>
    </main>
  </div>

</body>
</html>