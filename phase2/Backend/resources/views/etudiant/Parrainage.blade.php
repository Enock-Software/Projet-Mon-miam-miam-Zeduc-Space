<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mon Miam Miam – Parrainage</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/etudiant/Parrainage.css') }}">
  <link rel="stylesheet" href="{{ asset('css/etudiant/Animations.css') }}">
</head>
<body>
  <div class="page">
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
        <a href="{{ route('etudiant.parrainage') }}" class="is-active">Parrainage</a>
        <a href="{{ route('etudiant.reclamations') }}">Réclamations</a>
        <a href="{{ route('etudiant.profil') }}">Profil</a>
      </nav>
    </aside>

    <main>
      <header class="welcome">
        <small>Bienvenue !!!</small>
        <h1>{{ $utilisateur->nom }}</h1>
      </header>
      <section class="top">
        <article class="code-card">
          <p class="code-card__label">Votre code personnel</p>
          <div class="code" id="code">{{ $utilisateur->code_parrainage ?: 'Aucun code attribué' }}</div>
          @if ($utilisateur->code_parrainage)
            <div class="code-actions">
              <button class="pill-btn pill-btn--copy" type="button" id="copy">Copier</button>
              <button class="pill-btn pill-btn--share" type="button" id="share">Partager</button>
            </div>
          @endif
          <p class="code-card__note">Votre parrainage sera récompensé selon les conditions du programme.</p>
        </article>
        <article class="gain">
          <h2 class="gain__title">Filleuls parrainés</h2>
          <p class="gain__value">{{ $filleuls->where('recompense_obtenue', 1)->count() }}</p>
          <p class="gain__count">sur {{ $filleuls->count() }} inscription(s)</p>
        </article>
      </section>

      <h2 class="list-title">Mes filleuls</h2>
      <div class="list-card">
        <table class="list">
          <colgroup><col><col><col></colgroup>
          <thead>
            <tr><th>Filleul</th><th>Inscrit le</th><th>Récompense</th></tr>
          </thead>
          <tbody>
            @forelse ($filleuls as $filleul)
              <tr>
                <td>{{ $filleul->nom }}</td>
                <td>{{ \Illuminate\Support\Carbon::parse($filleul->date_inscription)->format('d/m/Y') }}</td>
                <td>
                  @if ($filleul->recompense_obtenue)
                    <span class="badge badge--ok">Obtenue</span>
                  @else
                    <span class="badge badge--attente">En attente</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="3">Vous n’avez encore aucun filleul.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @if ($utilisateur->code_parrainage)
        <script>
          var code = document.getElementById("code").textContent.trim();
          document.getElementById("copy").addEventListener("click", function () {
            navigator.clipboard.writeText(code);
            this.textContent = "Copié !";
          });
          document.getElementById("share").addEventListener("click", function () {
            if (navigator.share) {
              navigator.share({ title: "Mon Miam Miam", text: "Mon code parrain : " + code });
            } else {
              navigator.clipboard.writeText("Mon code parrain Mon Miam Miam : " + code);
            }
          });
        </script>
      @endif
    </main>
  </div>
</body>
</html>
