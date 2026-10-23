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
      @if (session('success'))
        <p role="status">{{ session('success') }}</p>
      @endif
      @if (session('error'))
        <p role="alert">{{ session('error') }}</p>
      @endif
      @if ($errors->any())
        <p role="alert">{{ $errors->first() }}</p>
      @endif

      <div class="filter-bar">
        <a href="{{ route('employe.commandes') }}" class="filter-btn {{ !request('statut') ? 'filter-btn--active' : '' }}">Toutes</a>
        <a href="{{ route('employe.commandes', ['statut' => 'en_attente']) }}" class="filter-btn {{ request('statut') == 'en_attente' ? 'filter-btn--active' : '' }}">En attente <span aria-hidden="true">◷</span></a>
        <a href="{{ route('employe.commandes', ['statut' => 'validee']) }}" class="filter-btn {{ request('statut') == 'validee' ? 'filter-btn--active' : '' }}">Validée <span aria-hidden="true">✓</span></a>
        <a href="{{ route('employe.commandes', ['statut' => 'livree']) }}" class="filter-btn {{ request('statut') == 'livree' ? 'filter-btn--active' : '' }}">Livrée <span aria-hidden="true">⌄</span></a>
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
                <td>{{ $cmd->plats->pluck('nom')->join(', ') ?: '—' }}</td>
                <td>{{ number_format($cmd->montant_total, 0, ',', ' ') }} F</td>
                <td class="time">{{ \Carbon\Carbon::parse($cmd->date_commande)->format('H:i') }}</td>
                <td>
                  <span class="badge badge--{{ $cmd->statut }}">
                    {{ ucfirst(str_replace('_', ' ', $cmd->statut)) }}
                  </span>
                  @if ($cmd->statut === 'en_attente' || $cmd->statut === 'en_preparation')
                    <form action="{{ route('employe.commandes.statut', $cmd->id_commande) }}" method="POST">
                      @csrf
                      <input type="hidden" name="statut" value="{{ $cmd->statut === 'en_attente' ? 'en_preparation' : 'livree' }}">
                      <button type="submit">
                        {{ $cmd->statut === 'en_attente' ? 'Démarrer la préparation' : 'Marquer comme livrée' }}
                      </button>
                    </form>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="6">Aucune commande ne correspond à ce filtre.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

      {{ $commandes->links() }}
    </main>
  </div>

</body>
</html>