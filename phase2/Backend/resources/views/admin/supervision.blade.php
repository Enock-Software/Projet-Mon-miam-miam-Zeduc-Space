<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Supervision - Mon Miam Miam</title>
  <link rel="stylesheet" href="{{ asset('css/employe/dashboard.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/profil.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/dashboard-admin.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/supervision.css') }}">
</head>
<body>
  <div class="app-layout">
    @include('layouts.sidebar-admin')
    <div class="content-col">
      <header class="topbar"><div><div class="topbar__hello">ESPACE ADMINISTRATEUR</div><div class="topbar__name">{{ $admin->nom }}</div></div></header>
      <main class="main-content">
      <div class="adm-head">
        <header class="page-header"><h1 class="page-header__title">Supervision</h1><p class="page-header__subtitle">Commandes et réclamations depuis la base de données.</p></header>
        <nav class="tabs sup-periode" aria-label="Période">
          <a class="tab {{ $periode === 'jour' ? 'tab--active' : '' }}" href="{{ route('admin.supervision', ['periode' => 'jour']) }}">Aujourd’hui</a>
          <a class="tab {{ $periode === '7j' ? 'tab--active' : '' }}" href="{{ route('admin.supervision', ['periode' => '7j']) }}">7 derniers jours</a>
          <a class="tab {{ $periode === '30j' ? 'tab--active' : '' }}" href="{{ route('admin.supervision', ['periode' => '30j']) }}">30 derniers jours</a>
        </nav>
      </div>
      <section class="sup-stats">
        <article class="card adm-stat"><span class="stat__tag">COMMANDES</span><strong class="adm-stat__value">{{ $nombreCommandes }}</strong></article>
        <article class="card adm-stat"><span class="stat__tag">CHIFFRE D’AFFAIRES</span><strong class="adm-stat__value">{{ number_format($revenu, 0, ',', ' ') }} F</strong></article>
        <article class="card adm-stat"><span class="stat__tag">RÉCLAMATIONS OUVERTES</span><strong class="adm-stat__value">{{ $nombreReclamations }}</strong></article>
      </section>

      <section class="card sup-section">
        <h2 class="card__title">Commandes</h2>
        <div class="table-wrap"><table class="adm-table">
          <thead><tr><th>N°</th><th>Client</th><th>Date</th><th>Montant</th><th>Statut</th></tr></thead>
          <tbody>
            @forelse ($commandes as $commande)
              <tr>
                <td>#{{ $commande->id_commande }}</td>
                <td>{{ $commande->utilisateur?->nom ?? 'Client' }}</td>
                <td>{{ \Illuminate\Support\Carbon::parse($commande->date_commande)->format('d/m/Y H:i') }}</td>
                <td>{{ number_format($commande->montant_total, 0, ',', ' ') }} F</td>
                <td>{{ ucfirst(str_replace('_', ' ', $commande->statut)) }}</td>
              </tr>
            @empty
              <tr><td colspan="5">Aucune commande sur cette période.</td></tr>
            @endforelse
          </tbody>
        </table></div>
        {{ $commandes->links() }}
      </section>

      <section class="card">
        <h2 class="card__title">Réclamations ouvertes</h2>
        <div class="table-wrap"><table class="adm-table">
          <thead><tr><th>N°</th><th>Client</th><th>Commande</th><th>Objet</th><th>Statut</th></tr></thead>
          <tbody>
            @forelse ($reclamations as $reclamation)
              <tr>
                <td>#{{ $reclamation->id_reclamation }}</td>
                <td>{{ $reclamation->utilisateur?->nom ?? 'Client' }}</td>
                <td>{{ $reclamation->id_commande ? '#'.$reclamation->id_commande : '—' }}</td>
                <td>{{ $reclamation->objet }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $reclamation->statut)) }}</td>
              </tr>
            @empty
              <tr><td colspan="5">Aucune réclamation ouverte.</td></tr>
            @endforelse
          </tbody>
        </table></div>
      </section>
    </main>
    </div>
  </div>
</body>
</html>
