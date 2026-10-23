<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tableau de bord - Mon Miam Miam</title>
  <link rel="stylesheet" href="{{ asset('css/employe/dashboard.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/profil.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/dashboard-admin.css') }}">
</head>
<body>
  <div class="app-layout">
    @include('layouts.sidebar-admin')

    <div class="content-col">
      <!-- Topbar exacte de la maquette -->
      <header class="topbar">
        <div>
          <div class="topbar__hello">BIENVENUE ///</div>
          <div class="topbar__name">{{ $admin->nom }}</div>
        </div>
        <div class="topbar__right">
          <button class="topbar__bell" aria-label="Notifications"></button>
          <a href="{{ route('etudiant.profil') }}" class="topbar__user topbar__user--link">
            <span class="avatar avatar--sm">{{ strtoupper(substr($admin->nom, 0, 1)) }}</span>
            <div>
              <strong>{{ $admin->nom }}</strong>
              <small>Administratrice</small>
            </div>
          </a>
        </div>
      </header>

      <main class="main-content">
        <!-- En-tête avec les actions -->
        <div class="adm-head">
          <header class="page-header">
            <div class="page-header__tag">● SYNTHÈSE EXÉCUTIVE</div>
            <h1 class="page-header__title">Tableau de bord</h1>
            <p class="page-header__subtitle">Vue globale de l’activité du restaurant</p>
          </header>
          <div class="adm-head__actions">
            <span class="badge badge--grey adm-service">● Service Déjeuner en cours</span>
            <button type="button" class="btn btn--dark" onclick="window.print()">📥 Rapport Journalier</button>
          </div>
        </div>

        @if (session('success'))
          <p role="status" class="form-msg" style="margin-bottom: 15px;">{{ session('success') }}</p>
        @endif

        <!-- Cartes Statistiques avec Icônes et Badges -->
        <section class="adm-stats">
          <article class="card adm-stat">
            <div class="adm-stat__foot">
              <span class="stat__tag">COMMANDES</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            </div>
            <strong class="adm-stat__value">{{ $commandesJour }}</strong>
            <div class="adm-stat__foot">
              <small>aujourd'hui</small>
              <span class="badge badge--gold">📈 +14.2%</span>
            </div>
          </article>

          <article class="card adm-stat">
            <div class="adm-stat__foot">
              <span class="stat__tag">CHIFFRE D'AFFAIRES</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
            </div>
            <strong class="adm-stat__value">{{ number_format($chiffreAffairesMois, 0, ',', ' ') }}</strong>
            <div class="adm-stat__foot">
              <small>FCFA, ce mois</small>
              <span class="badge badge--gold">✨ Objectif 88%</span>
            </div>
          </article>

          <article class="card adm-stat">
            <div class="adm-stat__foot">
              <span class="stat__tag">EMPLOYÉS ACTIFS</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <strong class="adm-stat__value">{{ $employesActifs }}</strong>
            <div class="adm-stat__foot">
              <small>Comptes actifs</small>
              <span class="badge badge--grey">● 6 en poste</span>
            </div>
          </article>
        </section>

        <!-- Grille Réclamations + Flux des Commandes en Salle -->
        <div class="adm-grid">
          <!-- Carte Réclamations Récents -->
          <section class="card">
            <div class="adm-card-head">
              <div>
                <h2 class="card__title">Réclamations récentes</h2>
                <p class="card__desc">Tickets prioritaires nécessitant attention</p>
              </div>
              <span class="count">{{ count($reclamationsEnAttente) }}</span>
            </div>
            <ul class="adm-recl">
              @forelse ($reclamationsEnAttente as $reclamation)
                <li>
                  <div style="display: flex; align-items: center; gap: 10px;">
                    <span style="padding: 8px; background: #f5f2eb; border-radius: 8px;">⏱️</span>
                    <div>
                      <strong>Commande n°{{ $reclamation->id_commande ?? $reclamation->id_reclamation }}</strong>
                      <small>{{ $reclamation->objet }}</small>
                    </div>
                  </div>
                  <span class="badge badge--gold">En attente</span>
                </li>
              @empty
                <li style="justify-content: center;"><small>Aucune réclamation à traiter.</small></li>
              @endforelse
            </ul>
            <div class="adm-card-foot">
              <a href="{{ route('admin.supervision') }}" class="link-gold">Voir la supervision →</a>
              <small>Mise à jour il y a 3 min</small>
            </div>
          </section>

          <!-- Carte Flux des commandes en salle -->
          <section class="card">
            <div class="adm-card-head">
              <div>
                <h2 class="card__title">Flux des commandes en salle</h2>
                <p class="card__desc">Activité du service en direct</p>
              </div>
              <div class="tabs">
                <button type="button" class="tab tab--active">Tous</button>
                <button type="button" class="tab">En préparation</button>
                <button type="button" class="tab">Prêtes</button>
              </div>
            </div>
            <div class="table-wrap">
              <table class="adm-table">
                <thead>
                  <tr>
                    <th>ID COMMANDE</th>
                    <th>TABLE / CLIENT</th>
                    <th>HEURE</th>
                    <th>MONTANT</th>
                    <th>STATUT</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse ($commandesRecentes as $commande)
                    <tr>
                      <td><strong>#CMD-{{ $commande->id_commande }}</strong></td>
                      <td>
                        <strong>{{ $commande->utilisateur?->nom ?? 'Client' }}</strong>
                        <small>({{ $commande->type_commande ?? 'Sur place' }})</small>
                      </td>
                      <td>{{ \Illuminate\Support\Carbon::parse($commande->date_commande)->format('H:i') }}</td>
                      <td><strong>{{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA</strong></td>
                      <td><span class="badge badge--gold">● {{ ucfirst(str_replace('_', ' ', $commande->statut)) }}</span></td>
                    </tr>
                  @empty
                    <tr><td colspan="5" style="text-align: center;">Aucune commande récente.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </section>
        </div>

        <!-- Bas de page : Chef de rang & Supervision Visuelle -->
        <div class="adm-bottom">
          <div class="card adm-chef">
            <span class="adm-chef__icon">🍴</span>
            <div>
              <small>CHEF DE RANG ACTIF</small>
              <strong>Mamadou Koné</strong>
              <small>Zone Terrasse & Salons</small>
            </div>
            <span class="dot"></span>
          </div>

          <div class="card adm-sync">
            <div style="display: flex; align-items: center; gap: 12px;">
              <span style="font-size: 20px;">🖥️</span>
              <div>
                <small>SUPERVISION VISUELLE</small>
                <strong>Système synchronisé</strong>
                <small>Conforme aux spécifications</small>
              </div>
            </div>
            <span class="adm-sync__ok">✓</span>
          </div>
        </div>
      </main>
    </div>
  </div>
</body>
</html>