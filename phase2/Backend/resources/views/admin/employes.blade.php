<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Comptes employés - Mon Miam Miam</title>
  <link rel="stylesheet" href="{{ asset('css/employe/dashboard.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/profil.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/dashboard-admin.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/supervision.css') }}">
</head>
<body>
  <div class="app-layout">
    @include('layouts.sidebar-admin')
    <div class="content-col">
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
              <small>Administratrice</small>
            </div>
          </div>
        </div>
      </header>

      <main class="main-content">
        <!-- En-tête avec bouton modale -->
        <div class="adm-head">
          <header class="page-header">
            <div class="page-header__tag">● PERSONNEL & PERMISSIONS</div>
            <h1 class="page-header__title">Comptes employés</h1>
            <p class="page-header__subtitle">Créez, modifiez et désactivez les comptes du personnel du restaurant avec affectation des privilèges d'accès.</p>
          </header>
          <div class="adm-head__actions">
            <button type="button" class="btn btn--dark" onclick="document.getElementById('modal-creer-employe').showModal()">+ Créer un employé</button>
          </div>
        </div>

        @if (session('success'))
          <div role="status" class="alert alert-success" style="padding: 12px 16px; margin-bottom: 20px; background: #d9f2b0; color: #1f3d0b; border: 1px solid #6aa63a; border-radius: 8px; font-weight: 500;">
            {{ session('success') }}
          </div>
        @endif

        @if (session('error'))
          <div role="alert" class="alert alert-error" style="padding: 12px 16px; margin-bottom: 20px; background: #fde8e8; color: #9b1c1c; border: 1px solid #f8b4b4; border-radius: 8px; font-weight: 500;">
            {{ session('error') }}
          </div>
        @endif

        <!-- Statistiques supérieures -->
        <section class="adm-stats" style="grid-template-columns: repeat(4, minmax(0, 1fr)); margin-bottom: 20px;">
          <article class="card adm-stat">
            <div class="adm-stat__foot">
              <span class="stat__tag">EFFECTIF ACTIF</span>
              <span class="count">👤</span>
            </div>
            <strong class="adm-stat__value" style="font-size: 24px;">{{ $employes->total() ?? count($employes) }} membres</strong>
          </article>
          <article class="card adm-stat">
            <div class="adm-stat__foot">
              <span class="stat__tag">EN CUISINE</span>
              <span class="count">🍳</span>
            </div>
            <strong class="adm-stat__value" style="font-size: 24px;">Brigades</strong>
          </article>
          <article class="card adm-stat">
            <div class="adm-stat__foot">
              <span class="stat__tag">CAISSE & COMPTOIR</span>
              <span class="count">🪙</span>
            </div>
            <strong class="adm-stat__value" style="font-size: 24px;">Opérateurs</strong>
          </article>
          <article class="card adm-stat">
            <div class="adm-stat__foot">
              <span class="stat__tag">CONNEXIONS DU JOUR</span>
              <span class="count">🛡️</span>
            </div>
            <strong class="adm-stat__value" style="font-size: 24px;">100 % actif</strong>
          </article>
        </section>

        <!-- Grille principale : Tableau à gauche, Sommaire à droite -->
        <div class="adm-grid" style="grid-template-columns: minmax(0, 1.8fr) minmax(0, 1fr);">
          <section class="card">
            <div class="adm-card-head" style="align-items: center; margin-bottom: 14px;">
              <div style="display: flex; gap: 10px; width: 100%; align-items: center; flex-wrap: wrap;">
                <input type="text" placeholder="Rechercher par nom ou courriel..." class="sup-search" style="flex: 1; min-width: 180px;">
                <div style="display: flex; gap: 8px; align-items: center;">
                  <span style="font-size: 11px; color: var(--color-muted);">Rôle:</span>
                  <select class="sup-search" style="width: auto;">
                    <option>Tous les postes</option>
                  </select>
                  <button type="button" class="sup-btn sup-btn--light">🎛️ FILTRES</button>
                </div>
              </div>
            </div>

            <div class="table-wrap">
              <table class="adm-table">
                <thead>
                  <tr>
                    <th>EMPLOYÉ</th>
                    <th>RÔLE</th>
                    <th>DERNIÈRE ACTIVITÉ</th>
                    <th>ACTIONS</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse ($employes as $index => $employe)
                    <tr>
                      <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                          <span class="sup-avatar" style="width: 32px; height: 32px; background: #000; color: #fff; font-size: 11px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;">
                            E{{ $index + 1 }}
                          </span>
                          <div>
                            <strong>{{ $employe->nom }}</strong>
                            <small>{{ $employe->email }}</small>
                          </div>
                        </div>
                      </td>
                      <td>
                        <span class="badge badge--gold">{{ strtoupper($employe->role) }}</span>
                      </td>
                      <td>
                        Aujourd'hui
                        <small>{{ \Illuminate\Support\Carbon::parse($employe->updated_at)->format('H\hi') }}</small>
                      </td>
                      <td>
                        <div style="display: flex; gap: 6px; align-items: center; font-size: 11px;">
                          <a href="#" class="link-gold">Modifier</a>
                          <span>•</span>
                          <a href="#" class="link-gold">Réinitialiser le mot de passe</a>
                          <span>•</span>
                          <form action="{{ route('admin.employes.statut', $employe->id_utilisateur) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="statut_compte" value="{{ $employe->statut_compte === 'actif' ? 'inactif' : 'actif' }}">
                            <button type="submit" class="link-danger" style="border:0; background:none; cursor:pointer; font-weight:600;">
                              {{ $employe->statut_compte === 'actif' ? 'Désactiver' : 'Activer' }}
                            </button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  @empty
                    <tr><td colspan="4" style="text-align: center;">Aucun compte employé enregistré.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
            <div style="margin-top: 15px;">
              {{ $employes->links() }}
            </div>
          </section>

          <!-- Panneau latéral droit -->
          <div style="display: flex; flex-direction: column; gap: 20px;">
            <section class="card">
              <div class="adm-card-head" style="margin-bottom: 12px;">
                <h2 class="card__title" style="font-size: 15px;">Sommaire & Activité</h2>
                <span class="badge badge--gold" style="font-size: 9px;">EN DIRECT</span>
              </div>
              <ul style="list-style: none; padding: 0; margin: 0; font-size: 12px; display: flex; flex-direction: column; gap: 10px;">
                <li style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--color-line); padding-bottom: 8px;">
                  <span style="color: var(--color-muted);">Commandes du jour</span>
                  <strong>128 commandes</strong>
                </li>
                <li style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--color-line); padding-bottom: 8px;">
                  <span style="color: var(--color-muted);">CA ce mois</span>
                  <strong>1 598 000 FCFA</strong>
                </li>
                <li style="display: flex; justify-content: space-between; align-items: center; padding-top: 4px;">
                  <strong style="font-size: 13px;">SERVICE DÉJEUNER</strong>
                  <span class="badge badge--grey">● En cours</span>
                </li>
              </ul>
            </section>

            <section class="card">
              <div class="adm-card-head" style="margin-bottom: 12px;">
                <h2 class="card__title" style="font-size: 15px;">Réclamations récentes</h2>
                <span style="color: var(--color-danger); font-size: 11px; font-weight: 700;">3 prioritaires</span>
              </div>
              <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 10px;">
                <li style="padding: 10px; background: #fdfaf3; border-radius: 8px; border: 1.5px solid var(--color-line);">
                  <div style="display: flex; justify-content: space-between; align-items: center;">
                    <strong style="font-size: 12px;">Commande n°1042</strong>
                    <span class="badge badge--gold" style="font-size: 9px;">En attente</span>
                  </div>
                  <small style="color: var(--color-muted);">Retard de livraison</small>
                </li>
              </ul>
              <div style="margin-top: 12px;">
                <a href="{{ route('admin.supervision') }}" class="link-gold">Voir la supervision →</a>
              </div>
            </section>

            <div class="card adm-chef" style="padding: 14px;">
              <span class="adm-chef__icon">🍴</span>
              <div>
                <small>CHEF DE RANG ACTIF</small>
                <strong style="font-size: 13px;">Mamadou Koné</strong>
                <small>Chef de rang • Terrasse & Salons</small>
              </div>
              <span class="badge badge--green" style="font-size: 9px;">ACTIF</span>
            </div>
          </div>
        </div>
      </main>
    </div>
  </div>

  <!-- Fenêtre Modale pour Créer un Employé -->
  <dialog id="modal-creer-employe" class="sup-modal">
    <div class="adm-card-head" style="margin-bottom: 14px;">
      <h2 class="card__title">Créer un compte employé</h2>
      <button type="button" onclick="document.getElementById('modal-creer-employe').close()" style="border:0; background:none; font-size: 18px; cursor:pointer;">&times;</button>
    </div>
    <form action="{{ route('admin.employes.store') }}" method="POST" style="display: flex; flex-direction: column; gap: 12px;">
      @csrf
      <div class="field">
        <label style="font-size: 10px; font-weight: 700;">NOM COMPLET</label>
        <input name="nom" maxlength="100" placeholder="Ex: Jean Dupont" required value="{{ old('nom') }}" style="padding: 10px; border: 1px solid var(--color-line); border-radius: 8px; background: #faf8f4;">
      </div>
      <div class="field">
        <label style="font-size: 10px; font-weight: 700;">ADRESSE E-MAIL</label>
        <input type="email" name="email" maxlength="150" placeholder="employe@miam.com" required value="{{ old('email') }}" style="padding: 10px; border: 1px solid var(--color-line); border-radius: 8px; background: #faf8f4;">
      </div>
      <div class="field">
        <label style="font-size: 10px; font-weight: 700;">TÉLÉPHONE</label>
        <input name="telephone" maxlength="20" placeholder="+237 ..." value="{{ old('telephone') }}" style="padding: 10px; border: 1px solid var(--color-line); border-radius: 8px; background: #faf8f4;">
      </div>
      <div class="field">
        <label style="font-size: 10px; font-weight: 700;">RÔLE</label>
        <select name="role" required style="padding: 10px; border: 1px solid var(--color-line); border-radius: 8px; background: #faf8f4;">
          <option value="etudiant">Etudiant</option>
          <option value="employe">Employé</option>
          <option value="gerant">Gérant</option>
          <option value="admin">Administrateur</option>
        </select>
      </div>
      <div class="field">
        <label style="font-size: 10px; font-weight: 700;">MOT DE PASSE TEMPORAIRE</label>
        <input type="password" name="mot_de_passe" minlength="8" required style="padding: 10px; border: 1px solid var(--color-line); border-radius: 8px; background: #faf8f4;">
      </div>
      <div class="field">
        <label style="font-size: 10px; font-weight: 700;">CONFIRMER LE MOT DE PASSE</label>
        <input type="password" name="mot_de_passe_confirmation" minlength="8" required style="padding: 10px; border: 1px solid var(--color-line); border-radius: 8px; background: #faf8f4;">
      </div>
      <div class="sup-modal__actions" style="margin-top: 10px;">
        <button type="button" class="sup-btn sup-btn--light" onclick="document.getElementById('modal-creer-employe').close()">Annuler</button>
        <button type="submit" class="btn btn--dark">Créer le compte</button>
      </div>
    </form>
  </dialog>
</body>
</html>