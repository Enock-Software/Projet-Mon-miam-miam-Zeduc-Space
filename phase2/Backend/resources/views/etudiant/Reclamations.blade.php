<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mon Miam Miam – Réclamations</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
  <!-- Style de la page -->
<<<<<<< HEAD
  <link rel="stylesheet" href="{{ asset('css/etudiant/Reclamations.css') }}">
  <link rel="stylesheet" href="{{ asset('css/etudiant/Animations.css') }}">
=======
  <link rel="stylesheet" href="styles/Reclamations.css">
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
        <a href="{{ route('etudiant.fidelite') }}">Fidélité</a>
        <a href="{{ route('etudiant.parrainage') }}">Parrainage</a>
        <a href="{{ route('etudiant.reclamations') }}" class="is-active">Réclamations</a>
        <a href="{{ route('etudiant.profil') }}">Profil</a>
=======
        <a href="index.html">Tableau de Bord</a>
        <a href="commander.html">Commander</a>
        <a href="Mes_commandes.html">Mes commandes</a>
        <a href="Panier.html">Panier</a>
        <a href="Fidelite.html">Fidélité</a>
        <a href="Parrainage.html">Parrainage</a>
        <a href="Reclamations.html" class="is-active">Réclamations</a>
        <a href="Profil.html">Profil</a>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
      </nav>
    </aside>

    <main>
      <header class="welcome">
        <small>Bienvenue!!!</small>
<<<<<<< HEAD
        <h1>{{ $utilisateur->nom }}</h1>
      </header>

      <h2 class="title">Réclamations</h2>
      @if (session('success'))
        <p role="status">{{ session('success') }}</p>
      @endif
=======
        <h1>Britanny</h1>
      </header>

      <h2 class="title">Réclamations</h2>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027

      <div class="rec-card">
        <table class="rec">
          <colgroup><col><col><col><col></colgroup>
          <thead>
            <tr><th>N°</th><th>Commande</th><th>Motif</th><th>Statut</th></tr>
          </thead>
          <tbody>
<<<<<<< HEAD
            @forelse ($reclamations as $reclamation)
              <tr>
                <td>R-{{ $reclamation->id_reclamation }}</td>
                <td>{{ $reclamation->commande ? 'n°'.$reclamation->commande->id_commande : '—' }}</td>
                <td>{{ $reclamation->objet }}</td>
                <td>
                  @php
                    [$libelle, $classe] = match ($reclamation->statut) {
                      'resolue' => ['Résolue', 'traitee'],
                      'rejetee' => ['Rejetée', 'traitee'],
                      'en_cours' => ['En cours', 'attente'],
                      default => ['En attente', 'attente'],
                    };
                  @endphp
                  <span class="badge badge--{{ $classe }}">{{ $libelle }}</span>
                </td>
              </tr>
            @empty
              <tr><td colspan="4">Vous n’avez encore déposé aucune réclamation.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      {{ $reclamations->links() }}

      <a class="btn" href="{{ route('etudiant.nouvelle-reclamation') }}">Nouvelle réclamation</a>
    </main>
  </div>
=======
            <!-- badge--traitee = vert / badge--attente = jaune -->
            <tr><td>R-12</td><td>n°209</td><td>plat froid</td><td><span class="badge badge--traitee">Traitée</span></td></tr>
            <tr><td>R-15</td><td>n°210</td><td>heure de livraison tardive</td><td><span class="badge badge--attente">En attente</span></td></tr>
            <!-- Lignes vides : gardent les traits du tableau comme sur la maquette -->
            <tr><td>&nbsp;</td><td></td><td></td><td></td></tr>
            <tr><td>&nbsp;</td><td></td><td></td><td></td></tr>
            <tr><td>&nbsp;</td><td></td><td></td><td></td></tr>
          </tbody>
        </table>
      </div>

      <a class="btn" href="Nouvelle_reclamation.html">Nouvelle réclamation</a>
    </main>
  </div>
  <script src="scripts/script.js"></script>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
</body>
</html>