<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Commandes - Mon Miam Miam</title>
  <link rel="stylesheet" href="{{ asset('css/employe/commandes.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..700;1,400..700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

  <div class="app-layout">
    @include('layouts.sidebar-employe')

    <main class="main-content">
      <header class="page-header">
        <h1 class="page-header__title">Commandes</h1>
        <p class="page-header__subtitle">Filtrez par statut, cliquez pour le détail.</p>
      </header>

      <div class="filter-bar">
        <a href="{{ route('employe.commandes') }}" class="filter-btn {{ !request('statut') ? 'filter-btn--active' : '' }}">Toutes</a>
        <a href="{{ route('employe.commandes', ['statut' => 'en_attente']) }}" class="filter-btn {{ request('statut') == 'en_attente' ? 'filter-btn--active' : '' }}">En attente <span aria-hidden="true">◷</span></a>
        <a href="{{ route('employe.commandes', ['statut' => 'validee']) }}" class="filter-btn {{ request('statut') == 'validee' ? 'filter-btn--active' : '' }}">Validée <span aria-hidden="true">✓</span></a>
        <a href="{{ route('employe.commandes', ['statut' => 'servie']) }}" class="filter-btn {{ request('statut') == 'servie' ? 'filter-btn--active' : '' }}">Servie <span aria-hidden="true">⌄</span></a>
        <a href="{{ route('employe.commandes', ['statut' => 'annulee']) }}" class="filter-btn {{ request('statut') == 'annulee' ? 'filter-btn--active' : '' }}">Annulée <span aria-hidden="true">▣</span></a>
      </div>

      <div class="table-container">
        <table class="orders-table">
          <thead>
            <tr>
              <th>N °</th>
              <th>ÉTUDIANT</th>
              <th>ARTICLES</th>
              <th>MONTANT</th>
              <th>HEURE</th>
              <th>STATUT</th>
            </tr>
          </thead>
          <tbody>
            @forelse($commandes ?? [] as $cmd)
              <tr>
                <td><strong>n° {{ $cmd->id_commande }}</strong></td>
                <td>{{ $cmd->utilisateur->nom ?? 'Étudiant' }}</td>
                <td>{{ $cmd->articles_resume ?? 'Jus de bissap' }}</td>
                <td>{{ number_format($cmd->montant_total, 0, ',', ' ') }} F</td>
                <td class="time">{{ \Carbon\Carbon::parse($cmd->date_commande)->format('H:i') }}</td>
                <td>
                  <span class="badge badge--{{ $cmd->statut }}">
                    {{ ucfirst(str_replace('_', ' ', $cmd->statut)) }}
                  </span>
                </td>
              </tr>
            @empty
              <tr>
                <td><strong>n° 207</strong></td>
                <td>Farida SANKE-NKWEA</td>
                <td>Jus de bissap</td>
                <td>800 F</td>
                <td class="time">23:09</td>
                <td><span class="badge badge--pending">En attente</span></td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="order-detail-card">
        <div class="order-detail-card__header">
          <h2 class="order-detail-card__title">Commande n°207 &bull; Farida SANKE-NKWEA</h2>
          <span class="badge badge--pending">En attente</span>
        </div>

        <div class="order-detail-card__item">
          <span>Jus de bissap x 1</span>
          <strong>800 F</strong>
        </div>

        <div class="order-detail-card__footer">
          <div class="action-buttons">
            <button class="btn btn--black">Accepter la commande</button>
            <button class="btn btn--gold-light">Valider &ndash; commande servie</button>
            <button class="btn btn--outline-red">Annuler</button>
          </div>
          <div class="total-price">Total : 800 F</div>
        </div>
      </div>
    </main>
  </div>

</body>
</html>