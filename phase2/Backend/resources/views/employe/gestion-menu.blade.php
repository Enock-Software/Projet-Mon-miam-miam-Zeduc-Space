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
<<<<<<< HEAD
      @if (session('success'))
        <p role="status">{{ session('success') }}</p>
      @endif
      @if (session('error'))
        <p role="alert">{{ session('error') }}</p>
      @endif
      @if ($errors->any())
        <p role="alert">{{ $errors->first() }}</p>
      @endif
=======
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027

      <section class="section-block">
        <div class="section-block__header">
          <h2 class="section-title">Plats & boissons</h2>
<<<<<<< HEAD
          <details>
            <summary class="btn btn--gold-sm">+ Ajouter un plat</summary>
            <form action="{{ route('plat.store') }}" method="POST" class="form-card">
              @csrf
              <div class="form-row">
                <div><label>NOM</label><input type="text" name="nom" maxlength="120" required></div>
                <div><label>CATÉGORIE</label><input type="text" name="categorie" maxlength="50" required></div>
                <div><label>PRIX (FCFA)</label><input type="number" name="prix" min="1" step="1" required></div>
                <div><label>IMAGE (nom du fichier)</label><input type="text" name="image" maxlength="255" placeholder="plat.png"></div>
              </div>
              <div><label>DESCRIPTION</label><input type="text" name="description"></div>
              <label><input type="checkbox" name="disponible" value="1" checked> Disponible</label>
              <label><input type="checkbox" name="plat_du_jour" value="1"> Plat du jour</label>
              <button type="submit" class="btn btn--gold-sm">Enregistrer le plat</button>
            </form>
          </details>
        </div>

        <div class="card-list">
          @forelse($plats as $plat)
=======
          <button class="btn btn--gold-sm">+ Ajouter un plat</button>
        </div>

        <div class="card-list">
          @forelse($plats ?? [] as $plat)
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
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
<<<<<<< HEAD
                <form action="{{ route('plat.delete', $plat->id_plat) }}" method="POST" style="display:inline;">
=======
                <button class="btn-text">Modifier</button>
                <form action="{{ route('plat.delete', $plat->id_plat ?? $plat->id) }}" method="POST" style="display:inline;">
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-text btn-text--red">Supprimer</button>
                </form>
              </div>
            </div>
          @empty
<<<<<<< HEAD
            <p>Aucun plat enregistré.</p>
=======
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
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
          @endforelse
        </div>
      </section>

      <!-- Promotions -->
      <section class="section-block">
        <h2 class="section-title">Promotions (affichées sur l'accueil)</h2>
        
        <form action="{{ route('promo.store') }}" method="POST" class="form-card">
          @csrf
          <div class="form-row">
<<<<<<< HEAD
            <div><label>TITRE</label><input type="text" name="titre" required></div>
            <div><label>DESCRIPTION</label><input type="text" name="description"></div>
            <div><label>DÉBUT</label><input type="date" name="date_debut" required></div>
            <div><label>FIN</label><input type="date" name="date_fin" required></div>
          </div>
          <button type="submit" class="btn btn--gold-sm">Ajouter la promotion</button>
        </form>
        <div class="card-list">
          @forelse ($promotions as $promotion)
            <div class="menu-item">
              <div class="menu-item__info">
                <strong>{{ $promotion->titre }}</strong>
                <p class="desc">{{ $promotion->description }}</p>
              </div>
              <span>{{ \Illuminate\Support\Carbon::parse($promotion->date_debut)->format('d/m/Y') }} – {{ \Illuminate\Support\Carbon::parse($promotion->date_fin)->format('d/m/Y') }}</span>
            </div>
          @empty
            <p>Aucune promotion enregistrée.</p>
          @endforelse
        </div>
=======
            <div><label>BADGE</label><input type="text" name="badge" placeholder="-20 %"></div>
            <div><label>TITRE</label><input type="text" name="titre" required></div>
            <div><label>DESCRIPTION</label><input type="text" name="description" required></div>
            <div><label>VALIDITÉ</label><input type="text" name="validite" placeholder="Jusqu'au 15 oct."></div>
          </div>
          <button type="submit" class="btn btn--gold-sm">Ajouter la promotion</button>
        </form>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
      </section>

      <!-- Événements -->
      <section class="section-block">
        <h2 class="section-title">Événements (affichées sur l'accueil)</h2>
        
        <form action="{{ route('evenement.store') }}" method="POST" class="form-card">
          @csrf
          <div class="form-row">
            <div><label>TITRE</label><input type="text" name="titre" required></div>
<<<<<<< HEAD
            <div><label>DESCRIPTION / LIEU</label><input type="text" name="description"></div>
            <div><label>DÉBUT</label><input type="date" name="date_debut" required></div>
            <div><label>FIN</label><input type="date" name="date_fin" required></div>
          </div>
          <button type="submit" class="btn btn--gold-sm">Ajouter l'événement</button>
        </form>
        <div class="card-list">
          @forelse ($evenements as $evenement)
            <div class="menu-item">
              <div class="menu-item__info">
                <strong>{{ $evenement->titre }}</strong>
                <p class="desc">{{ $evenement->description }}</p>
              </div>
              <span>{{ \Illuminate\Support\Carbon::parse($evenement->date_debut)->format('d/m/Y H:i') }}</span>
            </div>
          @empty
            <p>Aucun événement enregistré.</p>
          @endforelse
        </div>
=======
            <div><label>DATE</label><input type="text" name="date" placeholder="dd/mm/yyyy"></div>
            <div><label>LIEU</label><input type="text" name="lieu" placeholder="Terrasse"></div>
            <div><label>HEURE</label><input type="text" name="heure" placeholder="20h00"></div>
          </div>
          <button type="submit" class="btn btn--gold-sm">Ajouter l'événement</button>
        </form>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
      </section>
    </main>
  </div>

</body>
</html>