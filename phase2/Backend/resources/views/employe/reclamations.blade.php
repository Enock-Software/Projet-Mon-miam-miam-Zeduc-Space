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
    </main>
  </div>

</body>
</html>