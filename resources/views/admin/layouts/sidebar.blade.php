<div class="theme-setting-wrapper">
  <div id="settings-trigger"><i class="ti-settings"></i></div>
  <div id="theme-settings" class="settings-panel">
    <i class="settings-close ti-close"></i>
    <p class="settings-heading">SIDEBAR SKINS</p>
    <div class="sidebar-bg-options selected" id="sidebar-light-theme"><div class="img-ss rounded-circle bg-light border mr-3"></div>Light</div>
    <div class="sidebar-bg-options" id="sidebar-dark-theme"><div class="img-ss rounded-circle bg-dark border mr-3"></div>Dark</div>
    <p class="settings-heading mt-2">HEADER SKINS</p>
    <div class="color-tiles mx-0 px-4">
      <div class="tiles success"></div>
      <div class="tiles warning"></div>
      <div class="tiles danger"></div>
      <div class="tiles info"></div>
      <div class="tiles dark"></div>
      <div class="tiles default"></div>
    </div>
  </div>
</div>
<!-- partial -->
<!-- partial:partials/_sidebar.html -->
<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <ul class="nav">
    <li class="nav-item">
      <a class="nav-link" href="{{route('dashboards.index')}}">
        <i class="icon-grid menu-icon"></i>
        <span class="menu-title">Dashboard</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link toggle-submenu" data-target="ui-basic" role="button">
        <i class="icon-layout menu-icon"></i>
        <span class="menu-title">Home Page</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="ui-basic">
        <ul class="nav flex-column sub-men">
          <li class="nav-item"> <a class="nav-link {{ Route::is('headers.create') ? 'active' : '' }}" href="{{route('headers.create')}}">Header Update</a></li>
          <li class="nav-item"><a class="nav-link {{ Route::is('banners.create') ? 'active' : '' }}" href="{{route('banners.create')}}">Banner Update</a></li>
          <li class="nav-item"> <a class="nav-link {{ Route::is('services.create') ? 'active' : '' }}" href="{{route('services.create')}}">Services Update</a></li>
          <li class="nav-item"> <a class="nav-link {{ Route::is('features.create') ? 'active' : '' }}" href="{{route('features.create')}}">Features Update</a></li>
          <li class="nav-item"> <a class="nav-link {{ Route::is('chooses.create') ? 'active' : '' }}" href="{{route('chooses.create')}}">Why Choose Update</a></li>
          <li class="nav-item"> <a class="nav-link {{ Route::is('partners.create') ? 'active' : '' }}" href="{{route('partners.create')}}">Partners Update</a></li>
          <li class="nav-item"> <a class="nav-link {{ Route::is('processes.create') ? 'active' : '' }}" href="{{route('processes.create')}}">Processes Update</a></li>
          <li class="nav-item"> <a class="nav-link {{ Route::is('studies.create') ? 'active' : '' }}" href="{{route('studies.create')}}">Protfolio Update</a></li>
          <li class="nav-item"> <a class="nav-link {{ Route::is('teams.create') ? 'active' : '' }}" href="{{route('teams.create')}}">Team Update</a></li>
          <li class="nav-item"> <a class="nav-link {{ Route::is('testimonials.create') ? 'active' : '' }}" href="{{route('testimonials.create')}}">Testimonials Update</a></li>
          <li class="nav-item"> <a class="nav-link {{ Route::is('blogs.create') ? 'active' : '' }}" href="{{route('blogs.create')}}">Blogs Update</a></li>
          <li class="nav-item"> <a class="nav-link {{ Route::is('ctas.create') ? 'active' : '' }}" href="{{route('ctas.create')}}">Cta Update</a></li>
        </ul>
      </div>
    </li>
    <li class="nav-item">
      <a class="nav-link {{ Route::is('contacts.create') ? 'active' : '' }}" href="{{route('contacts.create')}}">
        <i class="icon-grid-2 menu-icon"></i>
        <span class="menu-title">Contact Page</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link {{ Route::is('abouts.create') ? 'active' : '' }}" href="{{route('abouts.create')}}">
        <i class="icon-grid-2 menu-icon"></i>
        <span class="menu-title">About Page</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link {{ Route::is('details.create') ? 'active' : '' }}" href="{{route('details.create')}}">
        <i class="icon-grid-2 menu-icon"></i>
        <span class="menu-title">Service Details Page</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link {{ Route::is('itemdetails.create') ? 'active' : '' }}" href="{{route('itemdetails.create')}}">
        <i class="icon-grid-2 menu-icon"></i>
        <span class="menu-title">Add Details To Service</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link {{ Route::is('nex.era') ? 'active' : '' }}" href="{{route('nex.era')}}">
        <i class="icon-grid-2 menu-icon"></i>
        <span class="menu-title">Add Applicatin Image</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link {{ Route::is('delete.applications') ? 'active' : '' }}" href="{{route('delete.applications')}}">
        <i class="icon-grid-2 menu-icon"></i>
        <span class="menu-title">Delete Applications</span>
      </a>
    </li>
    @auth
        @if(auth()->user()->is_admin)
          <li class="nav-item">
            <a class="nav-link {{ Route::is('users.create') ? 'active' : '' }}" href="{{route('users.create')}}">
              <i class="icon-grid-2 menu-icon"></i>
              <span class="menu-title">Create New User</span>
            </a>
          </li>
        @endif
    @endauth
  </ul>
</nav>