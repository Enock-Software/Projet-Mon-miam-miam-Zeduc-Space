<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mon Miam Miam – Fidélité</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
  <!-- Style de la page -->
  <link rel="stylesheet" href="{{ asset('css/etudiant/Fidelite.css') }}">
  <link rel="stylesheet" href="{{ asset('css/etudiant/Animations.css') }}">
</head>
<body>
  <div class="page">

    <!-- ========== SIDEBAR ========== -->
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
        <a href="{{ route('etudiant.panier') }}">Panier</a>
        <!-- Ici, "Fidélité" est le lien actif -->
        <a href="{{ route('etudiant.fidelite') }}" class="is-active">Fidélité</a>
        <a href="{{ route('etudiant.parrainage') }}">Parrainage</a>
        <a href="{{ route('etudiant.reclamations') }}">Réclamations</a>
        <a href="{{ route('etudiant.profil') }}">Profil</a>
      </nav>
    </aside>

    <main>
      <header class="welcome">
        <small>Bienvenue!!!</small>
        <h1>{{ $utilisateur->nom }}</h1>
      </header>

      <!-- ========== CARTES DU HAUT : points + règles ========== -->
      <section class="top">

        <article class="points">
          <p class="points__label">Mes points</p>
          <p class="points__value">{{ $utilisateur->points_fidelite }} points</p>
          <!-- Modifier --progress pour changer le remplissage de la barre -->
          <div class="bar" style="--progress: {{ $progressionPoints }}%"><span></span></div>
          <p class="points__hint">{{ $pointsRestants }} points avant une réduction de {{ number_format($montantReduction, 0, ',', ' ') }} F</p>
        </article>

        <article class="rules">
          <h2 class="rules__title">Règles</h2>
          <ul>
            <li>{{ number_format($fcfaParPoint, 0, ',', ' ') }} F dépensés = 1 point</li>
            <li>{{ $pointsPourReduction }} points = {{ number_format($montantReduction, 0, ',', ' ') }} F de réduction</li>
            <li>Points valables {{ $dureeValiditePoints }} mois</li>
          </ul>
          <a href="{{ route('etudiant.panier') }}" class="btn btn--soft">Utiliser mes points</a>
        </article>
      </section>

      <!-- ========== HISTORIQUE DES POINTS ========== -->
      <h2 class="history-title">Historique</h2>

      <div class="history-card">
        <table class="history">
          <colgroup><col><col><col></colgroup>
          <thead>
            <tr><th>Opérations</th><th>Date</th><th>Points</th></tr>
          </thead>
          <tbody>
            @forelse ($historiquePoints as $operation)
              <tr>
                <td>{{ $operation->description }}</td>
                <td>{{ \Illuminate\Support\Carbon::parse($operation->date)->format('d/m/Y') }}</td>
                <td class="{{ $operation->points < 0 ? 'moins' : 'plus' }}">{{ $operation->points > 0 ? '+' : '' }}{{ $operation->points }}</td>
              </tr>
            @empty
              <tr><td colspan="3">Aucun mouvement de points enregistré.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </main>
  </div>
</body>
</html>