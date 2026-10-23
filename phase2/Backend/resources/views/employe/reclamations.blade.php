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

      @if (session('success'))
        <p role="status" class="form-msg" style="margin-bottom: 15px;">{{ session('success') }}</p>
      @endif

      <!-- Liste des réclamations en attente -->
      <section class="reclamation-list-card" style="margin-bottom: 24px;">
        <h2 class="reclamation-list-card__title">En attente ({{ count($reclamations ?? []) }})</h2>
        <div class="card-list">
          @forelse ($reclamations as $reclamation)
            <div class="reclamation-item" style="display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid var(--color-line);">
              <div>
                <strong>{{ $reclamation->commande ? 'Commande n°'.$reclamation->commande->id_commande : 'Réclamation R-'.$reclamation->id_reclamation }}</strong>
                <p class="desc" style="margin: 2px 0 0; color: var(--color-muted); font-size: 11px;">{{ $reclamation->objet }} &bull; {{ $reclamation->utilisateur->nom ?? 'Étudiant' }}</p>
              </div>
              <span class="badge badge--gold">{{ ucfirst(str_replace('_', ' ', $reclamation->statut)) }}</span>
            </div>
          @empty
            <p style="padding: 10px 0;">Aucune réclamation enregistrée.</p>
          @endforelse
        </div>
      </section>

      <!-- Détail et formulaire de réponse -->
      @if(isset($reclamations) && $reclamations->count() > 0)
        @php $activeRec = $reclamations->first(); @endphp
        <section class="reclamation-detail-card card" style="padding: 22px; border: 1px solid var(--color-line); border-radius: 16px; background: #fff;">
          <h2 class="reclamation-detail-card__title" style="font-family: var(--font-serif); font-size: 18px; font-weight: 500; margin-bottom: 8px;">
            {{ $activeRec->commande ? 'Commande n°'.$activeRec->commande->id_commande : 'Réclamation R-'.$activeRec->id_reclamation }}
          </h2>
          <p class="quote" style="font-size: 13px; color: var(--color-primary); margin-bottom: 16px;">
            <strong>Motif :</strong> {{ $activeRec->objet }}<br>
            <em>&laquo; {{ $activeRec->description }} &raquo;</em>
          </p>

          @if ($activeRec->reponse)
            <p style="background: #fdfaf3; padding: 12px; border-radius: 8px;"><strong>Réponse enregistrée :</strong> {{ $activeRec->reponse }}</p>
          @elseif (in_array($activeRec->statut, ['en_attente', 'en_cours'], true))
            <form class="response-form" action="{{ route('employe.reclamation.repondre') }}" method="POST">
              @csrf
              <input type="hidden" name="id_reclamation" value="{{ $activeRec->id_reclamation }}">
              <label for="reponse-{{ $activeRec->id_reclamation }}" style="display: block; font-size: 10px; font-weight: 700; letter-spacing: 1px; margin-bottom: 6px;">VOTRE RÉPONSE</label>
              <textarea id="reponse-{{ $activeRec->id_reclamation }}" name="reponse" required style="width: 100%; min-height: 90px; padding: 12px; border: 1px solid var(--color-line); border-radius: 10px; background: #faf8f4; font-family: var(--font-sans); font-size: 12px;" placeholder="Écrivez votre réponse ici..."></textarea>
              <div class="form-actions" style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 14px;">
                <button type="submit" class="btn btn--outline" style="border-color: var(--color-danger); color: var(--color-danger);">Rejeter</button>
                <button type="submit" class="btn btn--dark" style="background: var(--color-gold-tag); color: #fff; border: none;">Valider</button>
              </div>
            </form>
          @endif
        </section>
      @endif

      <div style="margin-top: 20px;">
        {{ $reclamations->links() }}
      </div>
    </main>
  </div>

</body>
</html>