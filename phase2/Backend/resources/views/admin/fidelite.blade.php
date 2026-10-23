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
      <!-- Topbar -->
      <header class="topbar">
        <div>
          <div class="topbar__hello">BIENVENUE !!!!</div>
          <div class="topbar__name">{{ $admin->nom }}</div>
        </div>
        <div class="topbar__right">
          <button class="topbar__bell" aria-label="Notifications"></button>
          <div class="topbar__user">
            <span class="avatar avatar--sm">E</span>
            <div>
              <strong>{{ $admin->nom }}</strong>
              <small>ADMINISTRATRICE</small>
            </div>
          </div>
        </div>
      </header>

      <main class="main-content">
        <!-- En-tête et interrupteur du programme -->
        <div class="fid-head">
          <header class="page-header">
            <div class="page-header__tag">● PROGRAMME DE FIDÉLITÉ & RÉCOMPENSES</div>
            <h1 class="page-header__title">Paramètres de fidélité</h1>
            <p class="page-header__subtitle">Définissez les règles de gain et de dépense des points pour fidéliser la clientèle du restaurant.</p>
          </header>

          <div class="card fid-switch">
            <div>
              <strong>Programme de fidélité <span class="badge badge--gold">ACTIF</span></strong>
              <small>Attribution automatique aux caisses</small>
            </div>
            <input type="checkbox" class="switch" checked aria-label="Activer le programme">
          </div>
        </div>

        @if (session('success'))
          <div class="toast" role="status">
            <span>✅</span>
            <div>
              <strong>Paramètres enregistrés avec succès</strong>
              <small>{{ session('success') }}</small>
            </div>
            <button type="button" onclick="this.parentElement.style.display='none'">&times;</button>
          </div>
        @endif
        @if ($errors->any())
          <p role="alert" class="link-danger" style="margin-bottom: 15px;">{{ $errors->first() }}</p>
        @endif

        <!-- 4 Cartes de statistiques supérieures -->
        <section class="fid-stats">
          <article class="card stat">
            <span class="stat__tag">TAUX CONVERSION GAIN</span>
            <strong class="stat__value">10 pts / 1 000 F</strong>
            <small>Soit 1 point / 100 FCFA</small>
          </article>
          <article class="card stat">
            <span class="stat__tag">VALEUR DU POINT</span>
            <strong class="stat__value">5 FCFA / pt</strong>
            <small>Remise brute directe</small>
          </article>
          <article class="card stat">
            <span class="stat__tag">ADHÉRENTS ACTIFS</span>
            <strong class="stat__value">{{ $adherentsActifs ?? '1 420' }} clients</strong>
            <span class="badge badge--gold">+18% ce trimestre</span>
          </article>
          <article class="card stat">
            <span class="stat__tag">DISTRIBUÉS CE MOIS</span>
            <strong class="stat__value">{{ $pointsDistribues ?? '84 500' }} pts</strong>
            <small>= 422 500 FCFA engagés</small>
          </article>
        </section>

        <!-- Formulaire principal des règles -->
        <form action="{{ route('admin.fidelite.update') }}" method="POST">
          @csrf
          <fieldset class="fid-rules">
            <!-- Règles de gain -->
            <section class="card">
              <div class="adm-card-head" style="margin-bottom: 12px;">
                <h2 class="card__title">Règles de gain de points</h2>
                <small style="color: var(--color-muted);">Conditions d'attribution automatique lors des commandes.</small>
              </div>

              <div class="fid-field">
                <label for="fcfa_par_point">Points gagnés pour 1 000 FCFA dépensés <span class="tag">RECOMMANDÉ</span></label>
                <div class="input-unit">
                  <input id="fcfa_par_point" type="number" name="fcfa_par_point" min="1" required
                    value="{{ old('fcfa_par_point', $parametres->get('fcfa_par_point', 10)) }}">
                  <span>POINTS</span>
                </div>
              </div>

              <div class="fid-field">
                <label for="montant_minimum">Montant minimum de commande</label>
                <div class="input-unit">
                  <input id="montant_minimum" type="number" name="montant_minimum" min="0" value="2000">
                  <span>FCFA</span>
                </div>
              </div>

              <div class="fid-field">
                <label for="points_parrainage">Points bonus de parrainage <span class="tag" style="color: #b36a00;">BONUS</span></label>
                <div class="input-unit">
                  <input id="points_parrainage" type="number" name="points_parrainage" min="0" value="50">
                  <span>POINTS</span>
                </div>
              </div>

              <small style="color: var(--color-muted); font-style: italic;">🕒 Arrondi automatique à l'entier inférieur appliqué en caisse.</small>
            </section>

            <!-- Règles de dépense -->
            <section class="card">
              <div class="adm-card-head" style="margin-bottom: 12px;">
                <h2 class="card__title">Règles de dépense de points</h2>
                <small style="color: var(--color-muted);">Modalités d'utilisation des points en réduction sur l'addition.</small>
              </div>

              <div class="fid-field">
                <label for="valeur_reduction">Valeur d'un point en FCFA</label>
                <div class="input-unit">
                  <input id="valeur_reduction" type="number" name="valeur_reduction" min="1" required
                    value="{{ old('valeur_reduction', 5) }}">
                  <span>FCFA</span>
                </div>
              </div>

              <div class="fid-field">
                <label for="points_pour_reduction">Nombre minimum de points pour réduction</label>
                <div class="input-unit">
                  <input id="points_pour_reduction" type="number" name="points_pour_reduction" min="1" required
                    value="{{ old('points_pour_reduction', 100) }}">
                  <span>POINTS</span>
                </div>
              </div>

              <div class="fid-field">
                <label for="pourcentage_max">Pourcentage max de réduction par commande</label>
                <div class="input-unit">
                  <input id="pourcentage_max" type="number" name="pourcentage_max" min="1" max="100" value="30">
                  <span>%</span>
                </div>
              </div>

              <small style="color: var(--color-muted); font-style: italic;">🛡️ Protège la marge du restaurant contre les abus.</small>
            </section>
          </fieldset>

          <!-- Aperçu en direct pour le client -->
          <section class="card fid-preview">
            <div class="fid-preview__head">
              <div>
                <h2 class="card__title">Aperçu en direct pour le client</h2>
                <p class="card__desc">Vérifiez la lisibilité et l'impact de vos règles selon une note moyenne.</p>
              </div>
              <span class="badge badge--gold">● SIMULATION TEMPS RÉEL</span>
            </div>

            <div class="fid-preview__grid">
              <div class="sim">
                <small>EXEMPLE COMMANDE</small>
                <strong>15 000 FCFA</strong>
                <small>Table 2 personnes (dîner)</small>
                <p>Crédit généré : <b class="badge badge--gold">+150 pts</b></p>
              </div>
              <div class="sim">
                <small>UTILISATION POINTS</small>
                <strong>500 pts cumulés</strong>
                <small>Solde du client</small>
                <p>Déduction immédiate : <b style="color: var(--color-danger);">-2 500 FCFA</b></p>
              </div>
              <div class="sim">
                <small>ADDITION FINALE</small>
                <strong>12 500 FCFA <s style="font-weight: normal; color: #999;">15 000 F</s></strong>
                <small>Reste à régler</small>
                <p>Taux remise : <b class="badge badge--gold">16.7% (Plafond 30%)</b></p>
              </div>
            </div>
          </section>

          <!-- Pied de page et boutons -->
          <div class="fid-foot">
            <small>Dernière mise à jour : 14 mai par Eloisha (Administratrice)</small>
            <div>
              <button type="button" class="link-gold">Rétablir les valeurs par défaut</button>
              <button type="submit" class="btn btn--dark">Enregistrer les paramètres</button>
            </div>
          </div>
        </form>
      </main>
    </div>
  </div>
</body>
</html>