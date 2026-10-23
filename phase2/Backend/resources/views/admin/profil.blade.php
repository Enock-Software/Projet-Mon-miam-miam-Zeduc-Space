<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil Administrateur - Mon Miam Miam</title>
  <link rel="stylesheet" href="{{ asset('css/employe/dashboard.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/profil.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..700;1,400..700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

  <div class="app-layout">
    <!-- Sidebar admin -->
    @include('layouts.sidebar-admin')

    <!-- Contenu -->
    <div class="content-col">
      <!-- Barre du haut -->
      <header class="topbar">
        <div>
          <div class="topbar__hello">BIENVENUE !!!!</div>
          <div class="topbar__name">{{ $admin->nom }}</div>
        </div>
        <div class="topbar__right">
          <button type="button" class="topbar__bell" aria-label="Notifications"></button>
          <div class="topbar__user">
            <span class="avatar avatar--sm" aria-hidden="true">{{ strtoupper(substr($admin->nom, 0, 1)) }}</span>
            <span><strong>{{ $admin->nom }}</strong><small>Administratrice</small></span>
          </div>
        </div>
      </header>

      <main class="main-content">
        <header class="page-header">
          <div class="page-header__tag">COMPTE &amp; SÉCURITÉ</div>
          <h1 class="page-header__title">Profil</h1>
          <p class="page-header__subtitle">Gérez vos informations personnelles et la sécurité de votre accès.</p>
        </header>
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

        @if (session('success'))
          <p role="status" class="form-msg" style="margin-bottom: 15px;">{{ session('success') }}</p>
        @endif
        @if ($errors->any())
          <p role="alert" class="link-danger" style="margin-bottom: 15px;">{{ $errors->first() }}</p>
        @endif

        <div class="profil-grid">
          <!-- Colonne gauche -->
          <div class="profil-col">
            <section class="card profil-card">
              <span class="avatar avatar--lg" aria-hidden="true">{{ strtoupper(substr($admin->nom, 0, 1)) }}</span>
              <h2 class="profil-card__name">{{ $admin->nom }}</h2>
              <span class="badge badge--gold">ADMINISTRATRICE</span>
              <p class="profil-card__mail">{{ $admin->email }}</p>
              <p class="profil-card__last">Dernière connexion · Aujourd'hui, {{ date('H\hi') }}</p>
              <button type="button" class="btn btn--outline btn--block">Changer la photo</button>
            </section>

            <section class="card">
              <h2 class="card__title">Activité récente</h2>
              <ul class="activity">
                <li><strong>Remboursement #CMD-2810 validé</strong><small>Il y a 18 min</small></li>
                <li><strong>Modification du barème VIP Gold</strong><small>Il y a 2 h</small></li>
                <li><strong>Création du compte employé E4</strong><small>Hier, 16h20</small></li>
              </ul>
              <a href="{{ route('admin.supervision') }}" class="link-gold">Voir le journal d'activité &rarr;</a>
            </section>
          </div>

          <!-- Colonne droite -->
          <div class="profil-col">
            <!-- Infos perso -->
            <section class="card">
              <h2 class="card__title">Informations personnelles</h2>
              <p class="card__desc">Ces informations apparaissent sur votre compte administrateur.</p>

              <form id="form-infos" action="{{ route('admin.profil.update') }}" method="POST" class="form-grid">
                @csrf
                @method('PUT')
                <div class="field">
                  <label for="prenom">PRÉNOM</label>
                  <input type="text" id="prenom" name="prenom" value="{{ explode(' ', $admin->nom)[0] ?? $admin->nom }}" autocomplete="given-name" required>
                </div>
                <div class="field">
                  <label for="nom">NOM</label>
                  <input type="text" id="nom" name="nom" value="{{ explode(' ', $admin->nom)[1] ?? '' }}" placeholder="Nom de famille" autocomplete="family-name">
                </div>
                <div class="field">
                  <label for="email">E-MAIL PROFESSIONNEL</label>
                  <input type="email" id="email" name="email" value="{{ $admin->email }}" autocomplete="email" required>
                </div>
                <div class="field">
                  <label for="tel">TÉLÉPHONE</label>
                  <input type="tel" id="tel" name="telephone" value="{{ $admin->telephone ?? '' }}" placeholder="+237 6** ** ** **" autocomplete="tel">
                </div>

                <div class="form-actions">
                  <span id="form-msg" class="form-msg" role="status"></span>
                  <button type="reset" class="btn btn--outline">Annuler</button>
                  <button type="submit" class="btn btn--dark">Enregistrer</button>
                </div>
              </form>
            </section>

            <!-- Sécurité -->
            <section class="card">
              <h2 class="card__title">Sécurité</h2>
              <p class="card__desc">Protégez l'accès à votre espace administrateur.</p>

              <div class="row">
                <div>
                  <strong>Mot de passe</strong>
                  <small>Dernière modification il y a 3 mois</small>
                </div>
                <a href="{{ route('password.request') }}" class="btn btn--outline">Changer le mot de passe</a>
              </div>

              <div class="row">
                <div>
                  <strong>Déconnecter tous les appareils</strong>
                  <small>Ferme toutes les sessions sauf celle-ci.</small>
                </div>
                <button type="button" id="btn-logout-all" class="btn btn--danger">Tout déconnecter</button>
              </div>

              <div class="sessions">
                <strong>Sessions actives</strong>
                <ul>
                  <li>
                    <span>Chrome · Windows — Douala</span>
                    <span class="badge badge--green">CET APPAREIL</span>
                  </li>
                  <li>
                    <span>Safari · iPhone — Douala</span>
                    <button type="button" class="link-danger">Déconnecter</button>
                  </li>
                </ul>
              </div>
            </section>

            <!-- Notifications -->
            <section class="card">
              <h2 class="card__title">Notifications</h2>
              <ul class="toggles">
                <li>
                  <label for="n1">Réclamation haute priorité</label>
                  <input type="checkbox" id="n1" class="switch" role="switch" checked>
                </li>
                <li>
                  <label for="n2">Rapport journalier par e-mail</label>
                  <input type="checkbox" id="n2" class="switch" role="switch" checked>
                </li>
                <li>
                  <label for="n3">Commande en attente depuis plus de 10 min</label>
                  <input type="checkbox" id="n3" class="switch" role="switch">
                </li>
              </ul>
            </section>
          </div>
        </div>
      </main>
    </div>
  </div>

  <script>
    // Tout déconnecter
    document.getElementById('btn-logout-all')?.addEventListener('click', () => {
      if (confirm("Déconnecter tous les autres appareils ?")) {
        document.querySelector('.sessions li:last-child')?.remove();
      }
    });

    // Déconnecter une session
    document.querySelectorAll('.link-danger').forEach((btn) => {
      btn.addEventListener('click', () => btn.closest('li').remove());
    });
  </script>
</body>
</html>