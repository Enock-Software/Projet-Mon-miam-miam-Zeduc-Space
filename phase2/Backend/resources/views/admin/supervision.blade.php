<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Supervision - Mon Miam Miam</title>
  <link rel="stylesheet" href="{{ asset('css/employe/dashboard.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/profil.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/dashboard-admin.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/supervision.css') }}">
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
              <small>Superviseur Général</small>
            </div>
          </div>
        </div>
      </header>
      
      <main class="main-content">
        <!-- En-tête + Périodes -->
        <div class="adm-head">
          <header class="page-header">
            <h1 class="page-header__title">Supervision</h1>
            <p class="page-header__subtitle">Centralisez les commandes, suivez les réclamations et analysez l'activité de votre entreprise en temps réel.</p>
          </header>
          <nav class="tabs sup-periode" aria-label="Période">
            <a class="tab {{ $periode === 'jour' ? 'tab--active' : '' }}" href="{{ route('admin.supervision', ['periode' => 'jour']) }}">Aujourd’hui</a>
            <a class="tab {{ $periode === '7j' ? 'tab--active' : '' }}" href="{{ route('admin.supervision', ['periode' => '7j']) }}">7 derniers jours</a>
            <a class="tab {{ $periode === '30j' ? 'tab--active' : '' }}" href="{{ route('admin.supervision', ['periode' => '30j']) }}">30 derniers jours</a>
          </nav>
        </div>

        <!-- 4 Cartes Statistiques supérieures -->
        <section class="adm-stats" style="grid-template-columns: repeat(4, minmax(0, 1fr)); margin-bottom: 20px;">
          <article class="card adm-stat">
            <div class="adm-stat__foot">
              <span class="stat__tag">COMMANDES TOTALES</span>
              <span class="count">📋</span>
            </div>
            <strong class="adm-stat__value" style="font-size: 24px;">{{ $nombreCommandes }}</strong>
            <div class="adm-stat__foot">
              <small>vs. période précédente</small>
              <span class="badge badge--gold">📈 +14.2%</span>
            </div>
          </article>

          <article class="card adm-stat">
            <div class="adm-stat__foot">
              <span class="stat__tag">COMMANDES EN ATTENTE</span>
              <span class="count">⏱️</span>
            </div>
            <strong class="adm-stat__value" style="font-size: 24px;">En cours</strong>
            <div class="adm-stat__foot">
              <small>Délai moyen de prise : 4 min</small>
            </div>
          </article>

          <article class="card adm-stat">
            <div class="adm-stat__foot">
              <span class="stat__tag">RÉCLAMATIONS OUVERTES</span>
              <span class="count" style="background: #fde4e6; color: #c0243a;">⚠️</span>
            </div>
            <strong class="adm-stat__value" style="font-size: 24px;">{{ $nombreReclamations }}</strong>
            <div class="adm-stat__foot">
              <span class="badge" style="background: #fde4e6; color: #c0243a; font-size: 9px;">Haute priorité</span>
              <small>1 dossier urgent à traiter</small>
            </div>
          </article>

          <article class="card adm-stat">
            <div class="adm-stat__foot">
              <span class="stat__tag">CHIFFRE D'AFFAIRES</span>
              <span class="count">💶</span>
            </div>
            <strong class="adm-stat__value" style="font-size: 22px;">{{ number_format($revenu, 0, ',', ' ') }} F</strong>
            <div class="adm-stat__foot">
              <small>Panier moyen</small>
              <span class="badge badge--gold">📈 +8.5%</span>
            </div>
          </article>
        </section>

        <!-- Commandes Récentes -->
        <section class="card sup-section" style="margin-bottom: 20px;">
          <div class="adm-card-head sup-toolbar" style="margin-bottom: 14px;">
            <div class="sup-title">
              <h2 class="card__title">Commandes Récentes</h2>
              <span class="badge badge--grey">{{ $nombreCommandes }} aujourd'hui</span>
            </div>
            <div class="sup-tools">
              <input type="text" placeholder="Rechercher une commande..." class="sup-search">
              <div class="tabs">
                <button type="button" class="tab tab--active">Tous</button>
                <button type="button" class="tab">En attente</button>
                <button type="button" class="tab">En cours</button>
                <button type="button" class="tab">Terminée</button>
                <button type="button" class="tab">Annulée</button>
              </div>
              <button type="button" class="sup-btn sup-btn--light">📥 Exporter</button>
            </div>
          </div>

          <div class="table-wrap">
            <table class="adm-table">
              <thead>
                <tr>
                  <th>N° COMMANDE</th>
                  <th>CLIENT</th>
                  <th>DATE</th>
                  <th>MONTANT</th>
                  <th>STATUT</th>
                  <th>ACTIONS</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($commandes as $commande)
                  <tr>
                    <td><strong>#CMD-{{ $commande->id_commande }}</strong></td>
                    <td>
                      <span class="sup-avatar">CL</span>
                      <strong>{{ $commande->utilisateur?->nom ?? 'Client' }}</strong>
                    </td>
                    <td>{{ \Illuminate\Support\Carbon::parse($commande->date_commande)->format('d/m/Y H:i') }}</td>
                    <td><strong>{{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA</strong></td>
                    <td>
                      <span class="sup-badge st--ok">{{ ucfirst(str_replace('_', ' ', $commande->statut)) }}</span>
                    </td>
                    <td>
                      <a href="#" class="link-gold">Voir les détails ></a>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="6" class="sup-vide">Aucune commande sur cette période.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
          <div class="sup-pager">
            <small>Affichage des résultats</small>
            <div>{{ $commandes->links() }}</div>
          </div>
        </section>

        <!-- Grille inférieure : Réclamations Récentes & Statistiques & Analyses -->
        <div class="sup-grid" style="margin-bottom: 20px;">
          <!-- Réclamations Récentes -->
          <section class="card">
            <div class="adm-card-head" style="margin-bottom: 12px;">
              <div>
                <h2 class="card__title">Réclamations Récentes</h2>
                <p class="card__desc">Dossiers et litiges clients à traiter</p>
              </div>
              <span class="badge" style="background: #fde4e6; color: #c0243a; font-size: 9px;">1 Haute priorité</span>
            </div>
            <div class="table-wrap">
              <table class="adm-table">
                <thead>
                  <tr>
                    <th>N°</th>
                    <th>CLIENT</th>
                    <th>OBJET</th>
                    <th>PRIORITÉ</th>
                    <th>STATUT</th>
                    <th>ACTION</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse ($reclamations as $reclamation)
                    <tr>
                      <td><strong>#REC-{{ $reclamation->id_reclamation }}</strong></td>
                      <td>{{ $reclamation->utilisateur?->nom ?? 'Client' }}</td>
                      <td>{{ $reclamation->objet }}</td>
                      <td><span class="sup-badge st--ko">HAUTE</span></td>
                      <td><span class="sup-badge st--warn">{{ ucfirst($reclamation->statut) }}</span></td>
                      <td><button type="button" class="sup-btn sup-btn--light" style="padding: 4px 8px; font-size: 10px;">Traiter</button></td>
                    </tr>
                  @empty
                    <tr><td colspan="6" class="sup-vide">Aucune réclamation ouverte.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
            <div style="margin-top: 12px;">
              <a href="#" class="link-gold">Voir toutes les réclamations →</a>
            </div>
          </section>

          <!-- Statistiques & Analyses -->
          <section class="card">
            <div class="adm-card-head" style="margin-bottom: 12px;">
              <div>
                <h2 class="card__title">Statistiques & Analyses</h2>
                <p class="card__desc">Courbes de commandes et répartition</p>
              </div>
              <div class="sup-legend">
                <span><i class="lg lg--gold"></i>Revenus</span>
                <span><i class="lg lg--dark"></i>Commandes</span>
              </div>
            </div>
            
            <div class="sup-days">
              <span>Lun</span><span>Mar</span><span>Mer</span><span>Jeu</span><span>Ven</span><span>Sam</span><span>Dim</span>
            </div>

            <div class="sup-bar">
              <div><span>Commandes Terminées</span><strong class="txt-ok">82%</strong></div>
              <div class="bar"><span class="bar__fill bar__fill--ok" style="width: 82%;"></span></div>
            </div>

            <div class="sup-bar">
              <div><span>En cours de traitement</span><strong class="txt-warn">14%</strong></div>
              <div class="bar"><span class="bar__fill bar__fill--warn" style="width: 14%;"></span></div>
            </div>

            <div class="sup-taux" style="margin-top: 16px;">
              <div>
                <small>Taux de résolution litiges</small>
                <strong>94.8%</strong>
              </div>
              <span class="badge badge--gold">Grade A+</span>
            </div>
          </section>
        </div>

        <!-- Journal d'Activité en Temps Réel -->
        <section class="card sup-section">
          <div class="adm-card-head" style="margin-bottom: 12px;">
            <div>
              <h2 class="card__title">Journal d'Activité en Temps Réel</h2>
              <p class="card__desc">Audit trail des interventions et modifications récentes sur la plateforme</p>
            </div>
            <button type="button" class="sup-btn sup-btn--light">🔄 Actualiser</button>
          </div>
          <div class="sup-footer">
            <span>Données synchronisées en direct avec la base de données MySQL.</span>
          </div>
        </section>
      </main>
    </div>
  </div>
</body>
</html>