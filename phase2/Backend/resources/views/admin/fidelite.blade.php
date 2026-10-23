<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Paramètres de fidélité - Mon Miam Miam</title>
  <link rel="stylesheet" href="{{ asset('css/employe/dashboard.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/profil.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/parametres-fidelite.css') }}">
</head>
<body>
  <div class="app-layout">
    @include('layouts.sidebar-admin')
    <div class="content-col">
      <header class="topbar"><div><div class="topbar__hello">ESPACE ADMINISTRATEUR</div><div class="topbar__name">{{ $admin->nom }}</div></div></header>
      <main class="main-content">
      <header class="page-header">
        <h1 class="page-header__title">Paramètres de fidélité</h1>
        <p class="page-header__subtitle">Règles lues et appliquées par les commandes et la fidélité.</p>
      </header>
      @if (session('success')) <p role="status">{{ session('success') }}</p> @endif
      @if ($errors->any()) <p role="alert">{{ $errors->first() }}</p> @endif
      <section class="fid-stats">
        <article class="card stat"><span class="stat__tag">ÉTUDIANTS ACTIFS</span><strong class="stat__value">{{ $adherentsActifs }}</strong></article>
        <article class="card stat"><span class="stat__tag">POINTS ATTRIBUÉS CE MOIS</span><strong class="stat__value">{{ $pointsDistribues }}</strong></article>
      </section>

      <form action="{{ route('admin.fidelite.update') }}" method="POST">
        @csrf
        <fieldset class="fid-rules"><section class="card">
        <h2 class="card__title">Règles de gain de points</h2>
        <div class="fid-field">
          <label for="fcfa_par_point">Montant dépensé pour gagner 1 point (FCFA)</label>
          <div class="input-unit"><input id="fcfa_par_point" type="number" name="fcfa_par_point" min="1" required
            value="{{ old('fcfa_par_point', $parametres->get('fcfa_par_point', 1000)) }}">
            <span>FCFA / POINT</span></div>
        </div>
        </section><section class="card">
        <h2 class="card__title">Règles de dépense de points</h2>
        <div class="fid-field">
          <label for="points_pour_reduction">Points nécessaires par réduction</label>
          <div class="input-unit"><input id="points_pour_reduction" type="number" name="points_pour_reduction" min="1" required
            value="{{ old('points_pour_reduction', $parametres->get('points_pour_reduction', 15)) }}">
            <span>POINTS</span></div>
        </div>
        <div class="fid-field">
          <label for="valeur_reduction">Valeur de la réduction (FCFA)</label>
          <div class="input-unit"><input id="valeur_reduction" type="number" name="valeur_reduction" min="1" required
            value="{{ old('valeur_reduction', $parametres->get('valeur_reduction', 1000)) }}">
            <span>FCFA</span></div>
        </div>
        <div class="fid-field">
          <label for="duree_validite_points">Validité des points (mois)</label>
          <div class="input-unit"><input id="duree_validite_points" type="number" name="duree_validite_points" min="1" max="120" required
            value="{{ old('duree_validite_points', $parametres->get('duree_validite_points', 12)) }}">
            <span>MOIS</span></div>
        </div>
        </section></fieldset>
        <button type="submit">Enregistrer les paramètres</button>
      </form>
      <p>Les primes de parrainage ne sont pas modifiables ici : leur montant et le moment de leur attribution restent à définir.</p>
    </main>
    </div>
  </div>
</body>
</html>
