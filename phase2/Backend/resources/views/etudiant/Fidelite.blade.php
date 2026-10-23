<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mon Miam Miam – Fidélité</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
  <!-- Style de la page -->
<<<<<<< HEAD
  <link rel="stylesheet" href="{{ asset('css/etudiant/Fidelite.css') }}">
  <link rel="stylesheet" href="{{ asset('css/etudiant/Animations.css') }}">
=======
  <link rel="stylesheet" href="styles/Fidelite.css">
  <link rel="stylesheet" href="styles/animations.css">
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
</head>
<body>
  <div class="page">

    <!-- ========== SIDEBAR ========== -->
    <aside class="sidebar">
      <div class="logo">
<<<<<<< HEAD
        <img src="{{ asset('images/Logo.png') }}" alt="">
=======
        <img src="assets/logo.png" alt="">
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
        <span>Mon <em>Miam</em> Miam</span>
      </div>
      <p class="sidebar__title">Espace Étudiants</p>
      <nav class="nav">
<<<<<<< HEAD
        <a href="{{ route('etudiant.index') }}">Tableau de Bord</a>
        <a href="{{ route('etudiant.commander') }}">Commander</a>
        <a href="{{ route('etudiant.commandes') }}">Mes commandes</a>
        <a href="{{ route('etudiant.panier') }}">Panier</a>
        <!-- Ici, "Fidélité" est le lien actif -->
        <a href="{{ route('etudiant.fidelite') }}" class="is-active">Fidélité</a>
        <a href="{{ route('etudiant.parrainage') }}">Parrainage</a>
        <a href="{{ route('etudiant.reclamations') }}">Réclamations</a>
        <a href="{{ route('etudiant.profil') }}">Profil</a>
=======
        <a href="index.html">Tableau de Bord</a>
        <a href="commander.html">Commander</a>
        <a href="Mes_commandes.html">Mes commandes</a>
        <a href="Panier.html">Panier</a>
        <!-- Ici, "Fidélité" est le lien actif -->
        <a href="Fidelite.html" class="is-active">Fidélité</a>
        <a href="Parrainage.html">Parrainage</a>
        <a href="Reclamations.html">Réclamations</a>
        <a href="Profil.html">Profil</a>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
      </nav>
    </aside>

    <main>
      <header class="welcome">
        <small>Bienvenue!!!</small>
<<<<<<< HEAD
        <h1>{{ $utilisateur->nom }}</h1>
=======
        <h1>Britanny</h1>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
      </header>

      <!-- ========== CARTES DU HAUT : points + règles ========== -->
      <section class="top">

        <article class="points">
          <p class="points__label">Mes points</p>
<<<<<<< HEAD
          <p class="points__value">{{ $utilisateur->points_fidelite }} points</p>
          <!-- Modifier --progress pour changer le remplissage de la barre -->
          <div class="bar" style="--progress: {{ $progressionPoints }}%"><span></span></div>
          <p class="points__hint">{{ $pointsRestants }} points avant une réduction de {{ number_format($montantReduction, 0, ',', ' ') }} F</p>
=======
          <p class="points__value">1240 points</p>
          <!-- Modifier --progress pour changer le remplissage de la barre -->
          <div class="bar" style="--progress: 84%"><span></span></div>
          <p class="points__hint">260 points avant un dessert offert</p>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
        </article>

        <article class="rules">
          <h2 class="rules__title">Règles</h2>
          <ul>
<<<<<<< HEAD
            <li>{{ number_format($fcfaParPoint, 0, ',', ' ') }} F dépensés = 1 point</li>
            <li>{{ $pointsPourReduction }} points = {{ number_format($montantReduction, 0, ',', ' ') }} F de réduction</li>
            <li>Points valables {{ $dureeValiditePoints }} mois</li>
          </ul>
          <a href="{{ route('etudiant.panier') }}" class="btn btn--soft">Utiliser mes points</a>
=======
            <li>1000F dépensés = 1 point</li>
            <li>15 points = 1000F de réduction</li>
            <li>Points valables 12 mois</li>
          </ul>
          <a href="Panier.html" class="btn btn--soft">Utiliser mes points</a>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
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
<<<<<<< HEAD
            @forelse ($historiquePoints as $operation)
              <tr>
                <td>{{ $operation->description }}</td>
                <td>{{ \Illuminate\Support\Carbon::parse($operation->date)->format('d/m/Y') }}</td>
                <td class="{{ $operation->points < 0 ? 'moins' : 'plus' }}">{{ $operation->points > 0 ? '+' : '' }}{{ $operation->points }}</td>
              </tr>
            @empty
              <tr><td colspan="3">Aucun mouvement de points enregistré.</td></tr>
            @endforelse
=======
            <!-- moins = rouge (points dépensés), plus = vert (points gagnés) -->
            <tr><td>Réduction utilisée</td><td>30/09/2026</td><td class="moins">-15</td></tr>
            <tr><td>Parrainage : aïcha</td><td>2/10/2026</td><td class="plus">+100</td></tr>
            <tr><td>commande n°211</td><td>18/10/2026</td><td class="plus">+1</td></tr>
            <tr><td>Commande n°212</td><td>21/10/2026</td><td class="plus">+2</td></tr>
            <tr><td>Réduction utilisée</td><td>22/10/2026</td><td class="moins">-10</td></tr>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
          </tbody>
        </table>
      </div>
    </main>
  </div>
<<<<<<< HEAD
=======
  <script src="scripts/script.js"></script>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
</body>
</html>