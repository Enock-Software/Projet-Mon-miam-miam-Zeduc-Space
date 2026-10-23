<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tableau de bord - Mon Miam Miam</title>
  <link rel="stylesheet" href="{{ asset('css/employe/dashboard.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..700;1,400..700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

  <div class="app-layout">
    @include('layouts.sidebar-employe')

    <main class="main-content">
      <header class="page-header">
        <h1 class="page-header__title">Bonjour, {{ session('user_nom', 'Awa') }}</h1>
        <p class="page-header__subtitle">Voici l'activité du jour au Zeduc@Space.</p>
      </header>

      <section class="stats-grid">
        <div class="stat-card stat-card--dark">
          <div class="stat-card__tag">COMMANDES DU JOUR</div>
          <div class="stat-card__value">{{ $commandesJourCount ?? 0 }}</div>
          <div class="stat-card__sub">{{ number_format($caJour ?? 0, 0, ',', ' ') }} F encaissés aujourd'hui</div>
        </div>

        <div class="stat-card">
          <div class="stat-card__tag">À VALIDER</div>
<<<<<<< HEAD
          <div class="stat-card__value">{{ $commandesAValiderCount }}</div>
=======
          <div class="stat-card__value">{{ $commandesAValiderCount ?? 2 }}</div>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
          <a href="{{ route('employe.commandes') }}" class="stat-card__link">Voir les commandes &rarr;</a>
        </div>

        <div class="stat-card">
          <div class="stat-card__tag">RÉCLAMATIONS EN ATTENTE</div>
<<<<<<< HEAD
          <div class="stat-card__value">{{ $reclamationsCount }}</div>
=======
          <div class="stat-card__value">{{ $reclamationsCount ?? 0 }}</div>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
          <a href="{{ route('employe.reclamations') }}" class="stat-card__link">Voir les réclamations &rarr;</a>
        </div>
      </section>

      <section class="dashboard-grid">
        <div>
          <h2 class="section-title">Commandes à valider</h2>
          <div class="card-list">
            @forelse($commandesAValider ?? [] as $cmd)
              <div class="order-item">
                <div><strong class="order-item__num">n° {{ $cmd->id_commande }}</strong> {{ $cmd->utilisateur->nom ?? 'Étudiant' }} {{ number_format($cmd->montant_total, 0, ',', ' ') }}F</div>
                <span class="order-item__time">{{ \Carbon\Carbon::parse($cmd->date_commande)->format('H:i') }}</span>
              </div>
            @empty
<<<<<<< HEAD
              <div class="order-item">Aucune commande à valider.</div>
=======
              <div class="order-item">
                <div><strong class="order-item__num">n° 207</strong> Farida SANKE-NKWEA 800F</div>
                <span class="order-item__time">23:09</span>
              </div>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
            @endforelse
          </div>
        </div>

        <div>
          <h2 class="section-title">Réclamations en attente</h2>
<<<<<<< HEAD
          <div class="card-list">
            @forelse ($reclamationsEnAttente as $reclamation)
              <div class="order-item">
                <div>
                  <strong>Réclamation R-{{ $reclamation->id_reclamation }}</strong>
                  {{ $reclamation->utilisateur->nom ?? 'Étudiant' }}
                  <p>{{ $reclamation->objet }}</p>
                </div>
                <a href="{{ route('employe.reclamations') }}">Consulter</a>
              </div>
            @empty
              <div class="empty-card">Aucune réclamation en attente.</div>
            @endforelse
=======
          <div class="empty-card">
            Aucune réclamation en attente.
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
          </div>
        </div>
      </section>
    </main>
  </div>

</body>
</html>