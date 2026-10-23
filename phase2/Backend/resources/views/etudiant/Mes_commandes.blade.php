<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mon Miam Miam – Mes commandes</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
  <!-- Style de la page -->
  <link rel="stylesheet" href="{{ asset('css/etudiant/Mes_commandes.css') }}">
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
        <a href="{{ route('etudiant.commandes') }}" class="is-active">Mes commandes</a>
        <a href="{{ route('etudiant.panier') }}">Panier</a>
        <a href="{{ route('etudiant.fidelite') }}">Fidélité</a>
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

      <h2 class="title">Mon historique de commande</h2>
      @if (session('success'))
        <p role="status">{{ session('success') }}</p>
      @endif
      @if (session('error'))
        <p role="alert">{{ session('error') }}</p>
      @endif

      <div class="table">
        <table class="history">
          <colgroup><col><col><col><col><col><col></colgroup>
          <thead>
            <tr><th>N°</th><th>Articles</th><th>Date</th><th>Montant</th><th>Statut</th><th>Action</th></tr>
          </thead>
          <tbody>
            @forelse ($commandes as $commande)
              @php
                [$libelleStatut, $classeStatut] = match ($commande->statut) {
                  'en_attente' => ['En attente', 'attente'],
                  'validee' => ['Validée', 'validee'],
                  'en_preparation' => ['En préparation', 'validee'],
                  'livree' => ['Livrée', 'terminee'],
                  'annulee' => ['Annulée', 'terminee'],
                  default => [ucfirst(str_replace('_', ' ', $commande->statut)), 'attente'],
                };
              @endphp
              <tr>
                <td>n°{{ $commande->id_commande }}</td>
                <td>{{ $commande->plats->pluck('nom')->join(', ') ?: '—' }}</td>
                <td>{{ \Illuminate\Support\Carbon::parse($commande->date_commande)->format('d/m/Y') }}</td>
                <td>{{ number_format($commande->montant_total, 0, ',', ' ') }}F</td>
                <td><span class="status status--{{ $classeStatut }}">{{ $libelleStatut }}</span></td>
                <td>
                  @if ($commande->statut === 'en_attente' && $commande->paiement?->statut !== 'reussi')
                    <form action="{{ route('etudiant.commandes.supprimer', $commande->id_commande) }}" method="POST" onsubmit="return confirm('Supprimer définitivement cette commande en attente ?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit">Supprimer</button>
                    </form>
                  @else
                    <span>—</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="6">Vous n’avez pas encore passé de commande.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      {{ $commandes->links() }}
    </main>
  </div>
</body>
</html>