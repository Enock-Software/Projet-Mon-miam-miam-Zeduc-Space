<aside class="sidebar">
  <div>
    <a href="{{ route('admin.dashboard') }}" class="sidebar__brand">
      <img src="{{ asset('images/Logo.png') }}" alt="" class="brand-logo">
      <span>Mon <span class="highlight">Miam</span> Miam</span>
    </a>
    <div class="sidebar__tag">ESPACE ADMINISTRATEUR</div>
    <nav class="sidebar__nav">
      <a href="{{ route('admin.dashboard') }}" class="sidebar__link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Tableau de bord</a>
      <a href="{{ route('admin.employes') }}" class="sidebar__link {{ request()->routeIs('admin.employes*') ? 'active' : '' }}">Comptes employés</a>
      <a href="{{ route('admin.supervision') }}" class="sidebar__link {{ request()->routeIs('admin.supervision') ? 'active' : '' }}">Supervision</a>
      <a href="{{ route('admin.fidelite') }}" class="sidebar__link {{ request()->routeIs('admin.fidelite') ? 'active' : '' }}">Paramètres de fidélité</a>
      <a href="{{ route('admin.profil') }}" class="sidebar__link {{ request()->routeIs('*.profil') ? 'active' : '' }}">Profil</a>
    </nav>
  </div>
  <img src="{{ asset('images/floral.png') }}" alt="" class="sidebar__floral">
  <a href="{{ route('deconnexion') }}" class="sidebar__logout">Se déconnecter</a>
</aside>