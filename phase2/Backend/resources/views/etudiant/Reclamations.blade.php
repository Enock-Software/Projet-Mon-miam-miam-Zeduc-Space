<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mon Miam Miam – Réclamations</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
  <!-- Style de la page -->
  <link rel="stylesheet" href="{{ asset('css/etudiant/Reclamations.css') }}">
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
        <a href="{{ route('etudiant.fidelite') }}">Fidélité</a>
        <a href="{{ route('etudiant.parrainage') }}">Parrainage</a>
        <a href="{{ route('etudiant.reclamations') }}" class="is-active">Réclamations</a>
        <a href="{{ route('etudiant.profil') }}">Profil</a>
      </nav>
    </aside>

    <main>
      <header class="welcome">
        <small>Bienvenue!!!</small>
        <h1>{{ $utilisateur->nom }}</h1>
      </header>

      <h2 class="title">Réclamations</h2>
      @if (session('success'))
        <p role="status">{{ session('success') }}</p>
      @endif

      <div class="rec-card">
        <table class="rec">
          <colgroup><col><col><col><col></colgroup>
          <thead>
            <tr><th>N°</th><th>Commande</th><th>Motif</th><th>Statut</th></tr>
          </thead>
          <tbody>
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
</body>
</html>