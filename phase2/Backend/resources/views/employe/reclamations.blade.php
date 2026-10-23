<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Réclamations - Mon Miam Miam</title>
  <link rel="stylesheet" href="{{ asset('css/employe/reclamations.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..700;1,400..700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

  <div class="app-layout">
    @include('layouts.sidebar-employe')

    <main class="main-content">
      <header class="page-header">
        <h1 class="page-header__title">Réclamations</h1>
        <p class="page-header__subtitle">Traitez les demandes des étudiants.</p>
      </header>

<<<<<<< HEAD
      @if (session('success'))
        <p role="status">{{ session('success') }}</p>
      @endif
      @forelse ($reclamations as $reclamation)
        <section class="reclamation-list-card">
          <h2 class="reclamation-list-card__title">Réclamation R-{{ $reclamation->id_reclamation }}</h2>
          <div class="reclamation-item">
            <div>
              <strong>{{ $reclamation->commande ? 'Commande n°'.$reclamation->commande->id_commande : 'Sans commande associée' }}</strong>
              <p class="desc">{{ $reclamation->objet }} &bull; {{ $reclamation->utilisateur->nom ?? 'Étudiant' }}</p>
            </div>
            <span class="badge badge--gold">{{ ucfirst(str_replace('_', ' ', $reclamation->statut)) }}</span>
          </div>
        </section>
        <section class="reclamation-detail-card">
          <h2 class="reclamation-detail-card__title">{{ $reclamation->objet }}</h2>
          <p class="quote">{{ $reclamation->description }}</p>
          @if ($reclamation->reponse)
            <p><strong>Réponse enregistrée :</strong> {{ $reclamation->reponse }}</p>
          @elseif (in_array($reclamation->statut, ['en_attente', 'en_cours'], true))
            <form class="response-form" action="{{ route('employe.reclamation.repondre') }}" method="POST">
              @csrf
              <input type="hidden" name="id_reclamation" value="{{ $reclamation->id_reclamation }}">
              <label for="reponse-{{ $reclamation->id_reclamation }}">Votre réponse</label>
              <textarea id="reponse-{{ $reclamation->id_reclamation }}" name="reponse" required></textarea>
              <div class="form-actions">
                <button type="submit" class="btn btn--gold">Enregistrer la réponse</button>
              </div>
            </form>
          @endif
        </section>
      @empty
        <section class="reclamation-list-card">Aucune réclamation enregistrée.</section>
      @endforelse
      {{ $reclamations->links() }}
=======
      <section class="reclamation-list-card">
        <h2 class="reclamation-list-card__title">En attente (3)</h2>

        <div class="reclamation-item">
          <div>
            <strong>Commande n°209</strong>
            <p class="desc">Plat froid &bull; Brice I.</p>
          </div>
          <span class="badge badge--gold">En attente</span>
        </div>
      </section>

      <section class="reclamation-detail-card">
        <h2 class="reclamation-detail-card__title">Commande n°209</h2>
        <p class="motif">Motif : plat froid à la livraison</p>
        <p class="quote">&laquo; Mon poulet DG est arrivé froid, je voudrais une compensation. &raquo;</p>

        <form class="response-form" action="{{ route('employe.reclamation.repondre') }}" method="POST">
          @csrf
          <label>VOTRE RÉPONSE</label>
          <textarea name="reponse" placeholder="Écrivez votre réponse à l'étudiant..."></textarea>

          <div class="form-actions">
            <button type="submit" class="btn btn--gold">Valider</button>
            <button type="button" class="btn btn--outline-red">Rejeter</button>
          </div>
        </form>
      </section>
>>>>>>> e44f2f81e2289a83c2a3c63a81068004594d0027
    </main>
  </div>

</body>
</html>