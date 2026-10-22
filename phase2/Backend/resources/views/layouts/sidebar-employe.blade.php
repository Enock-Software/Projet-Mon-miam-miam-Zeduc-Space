<aside class="sidebar">
  <div>
    <div class="sidebar__brand">
      <img src="{{ asset('images/Logo.png') }}" alt="Logo" class="brand-logo"> 
      <span>Mon <span class="highlight">Miam</span> Miam</span>
    </div>
    <div class="sidebar__tag">ESPACE EMPLOYÉ</div>
    
    <nav class="sidebar__nav">
      <a href="{{ route('employe.dashboard') }}" class="sidebar__link {{ request()->routeIs('employe.dashboard') ? 'sidebar__link--active' : '' }}">Tableau de bord</a>
      <a href="{{ route('employe.commandes') }}" class="sidebar__link {{ request()->routeIs('employe.commandes') ? 'sidebar__link--active' : '' }}">Commandes</a>
      <a href="{{ route('employe.gestion-menu') }}" class="sidebar__link {{ request()->routeIs('employe.gestion-menu') ? 'sidebar__link--active' : '' }}">Gestion du menu</a>
      <a href="{{ route('employe.reclamations') }}" class="sidebar__link {{ request()->routeIs('employe.reclamations') ? 'sidebar__link--active' : '' }}">Réclamations</a>
      <a href="{{ route('employe.statistiques') }}" class="sidebar__link {{ request()->routeIs('employe.statistiques') ? 'sidebar__link--active' : '' }}">Statistiques</a>
      
      <div class="sidebar__group">
        <a href="{{ route('deconnexion') }}" class="sidebar__link sidebar__link--gold">Déconnexion</a>
      </div>
    </nav>
  </div>

  <img src="{{ asset('images/floral.png') }}" alt="Motif floral" class="sidebar__floral">
  <div class="sidebar__profile">
    <span class="sidebar__profile-icon" aria-hidden="true"></span>
    <span><strong>{{ session('user_nom', 'Awa') }}</strong><small>Employé</small></span>
  </div>
</aside>