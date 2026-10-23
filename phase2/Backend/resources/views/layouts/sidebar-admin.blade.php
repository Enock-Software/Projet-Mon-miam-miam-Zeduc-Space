<aside class="sidebar">
  <div>
    <a href="{{ route('admin.dashboard') }}" class="sidebar__brand">
      <img src="{{ asset('images/Logo.png') }}" alt="" class="brand-logo">
      <span>Mon <span class="highlight">Miam</span> Miam</span>
    </a>
    <div class="sidebar__tag">ESPACE ADMINISTRATEUR</div>
    <nav class="sidebar__nav">
      <a href="{{ route('admin.dashboard') }}" class="sidebar__link">Tableau de bord</a>
      <a href="{{ route('admin.employes') }}" class="sidebar__link">Comptes employés</a>
      <a href="{{ route('admin.supervision') }}" class="sidebar__link">Supervision</a>
      <a href="{{ route('admin.fidelite') }}" class="sidebar__link">Paramètres de fidélité</a>
      <a href="{{ route('etudiant.profil') }}" class="sidebar__link">Profil</a>
    </nav>
  </div>
  <img src="{{ asset('images/floral.png') }}" alt="" class="sidebar__floral">
  <a href="{{ route('deconnexion') }}" class="sidebar__logout">Se déconnecter</a>
</aside>
