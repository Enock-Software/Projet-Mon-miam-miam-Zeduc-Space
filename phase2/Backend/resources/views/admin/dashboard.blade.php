<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tableau de bord administrateur - Mon Miam Miam</title>
  <link rel="stylesheet" href="{{ asset('css/employe/dashboard.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/profil.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/dashboard-admin.css') }}">
</head>
<body>
  <div class="app-layout">
    @include('layouts.sidebar-admin')
    <div class="content-col">
      <header class="topbar">
        <div><div class="topbar__hello">ESPACE ADMINISTRATEUR</div><div class="topbar__name">Bienvenue, {{ $admin->nom }}</div></div>
      </header>
      <main class="main-content">
      <header class="page-header">
        <h1 class="page-header__title">Tableau de bord</h1>
        <p class="page-header__subtitle">Vue globale de l’activité du restaurant.</p>
      </header>
      @if (session('success')) <p role="status">{{ session('success') }}</p> @endif
      <section class="adm-stats">
        <article class="card adm-stat"><span class="stat__tag">COMMANDES AUJOURD’HUI</span><strong class="adm-stat__value">{{ $commandesJour }}</strong></article>
        <article class="card adm-stat"><span class="stat__tag">CHIFFRE D’AFFAIRES DU MOIS</span><strong class="adm-stat__value">{{ number_format($chiffreAffairesMois, 0, ',', ' ') }} F</strong></article>
        <article class="card adm-stat"><span class="stat__tag">EMPLOYÉS ACTIFS</span><strong class="adm-stat__value">{{ $employesActifs }}</strong></article>
        <article class="card adm-stat"><span class="stat__tag">RÉCLAMATIONS À TRAITER</span><strong class="adm-stat__value">{{ $reclamationsAtraiter }}</strong></article>
      </section>

      <section class="card">
        <h2 class="card__title">Commandes récentes</h2>
        <div class="table-wrap"><table class="adm-table">
          <thead><tr><th>Commande</th><th>Client</th><th>Date</th><th>Montant</th><th>Statut</th></tr></thead>
          <tbody>
            @forelse ($commandesRecentes as $commande)
              <tr>
                <td>#{{ $commande->id_commande }}</td>
                <td>{{ $commande->utilisateur?->nom ?? 'Client' }}</td>
                <td>{{ \Illuminate\Support\Carbon::parse($commande->date_commande)->format('d/m/Y H:i') }}</td>
                <td>{{ number_format($commande->montant_total, 0, ',', ' ') }} F</td>
                <td>{{ ucfirst(str_replace('_', ' ', $commande->statut)) }}</td>
              </tr>
            @empty
              <tr><td colspan="5">Aucune commande enregistrée.</td></tr>
            @endforelse
          </tbody>
        </table></div>
      </section>

      <section class="card">
        <h2 class="card__title">Réclamations récentes</h2>
        @forelse ($reclamationsEnAttente as $reclamation)
          <p>#{{ $reclamation->id_reclamation }} — {{ $reclamation->objet }} ({{ $reclamation->statut }})</p>
        @empty
          <p>Aucune réclamation à traiter.</p>
        @endforelse
      </section>
    </main>
    </div>
  </div>
</body>
</html>
