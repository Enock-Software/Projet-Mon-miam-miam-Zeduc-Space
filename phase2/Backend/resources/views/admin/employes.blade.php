<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Comptes employés - Mon Miam Miam</title>
  <link rel="stylesheet" href="{{ asset('css/employe/dashboard.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin/profil.css') }}">
</head>
<body>
  <div class="app-layout">
    @include('layouts.sidebar-admin')
    <div class="content-col">
      <header class="topbar"><div><div class="topbar__hello">ESPACE ADMINISTRATEUR</div><div class="topbar__name">{{ $admin->nom }}</div></div></header>
      <main class="main-content">
      <header class="page-header"><h1 class="page-header__title">Comptes employés</h1></header>
      @if (session('success')) <p role="status">{{ session('success') }}</p> @endif
      @if ($errors->any()) <p role="alert">{{ $errors->first() }}</p> @endif

      <details>
        <summary>Créer un compte employé</summary>
        <form action="{{ route('admin.employes.store') }}" method="POST">
          @csrf
          <p><label>Nom <input name="nom" maxlength="100" required value="{{ old('nom') }}"></label></p>
          <p><label>E-mail <input type="email" name="email" maxlength="150" required value="{{ old('email') }}"></label></p>
          <p><label>Téléphone <input name="telephone" maxlength="20" value="{{ old('telephone') }}"></label></p>
          <p>
            <label>Rôle
              <select name="role" required>
                <option value="employe">Employé</option>
                <option value="gerant">Gérant</option>
              </select>
            </label>
          </p>
          <p><label>Mot de passe temporaire <input type="password" name="mot_de_passe" minlength="8" required></label></p>
          <p><label>Confirmer le mot de passe <input type="password" name="mot_de_passe_confirmation" minlength="8" required></label></p>
          <button type="submit">Créer le compte</button>
        </form>
      </details>

      <h2 class="section-title">Comptes existants</h2>
      <div class="card-list"><table>
        <thead><tr><th>Nom</th><th>E-mail</th><th>Rôle</th><th>Statut</th><th>Action</th></tr></thead>
        <tbody>
          @forelse ($employes as $employe)
            <tr>
              <td>{{ $employe->nom }}</td>
              <td>{{ $employe->email }}</td>
              <td>{{ ucfirst($employe->role) }}</td>
              <td>{{ ucfirst($employe->statut_compte) }}</td>
              <td>
                <form action="{{ route('admin.employes.statut', $employe->id_utilisateur) }}" method="POST">
                  @csrf
                  @method('PATCH')
                  <input type="hidden" name="statut_compte" value="{{ $employe->statut_compte === 'actif' ? 'inactif' : 'actif' }}">
                  <button type="submit">{{ $employe->statut_compte === 'actif' ? 'Désactiver' : 'Activer' }}</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5">Aucun compte employé enregistré.</td></tr>
          @endforelse
        </tbody>
      </table></div>
      {{ $employes->links() }}
    </main>
    </div>
  </div>
</body>
</html>
