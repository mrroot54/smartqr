<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
  <meta name="theme-color" content="#14B8A6">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>@yield('title', 'Dashboard') | Green Leaf Kitchen</title>
  
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Your Main Stylesheet -->
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">

  <!-- Page Specific Styles -->
  @stack('styles')
  
  <!-- GSAP -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
</head>

<body>

  <!-- Header -->
  <header class="header">
    <div class="header-content">
      
      <!-- LEFT SIDE: Brand & User Name -->
      <div class="header-info">
        <div class="brand-title">Green Leaf Kitchen</div>
        
        <!-- ✅ CHANGE: Ab yahan Username dikhega -->
        <p class="header-subtitle">
            Hello, {{ Auth::user()->name }}!
        </p>
      </div>

      <!-- RIGHT SIDE: Profile Dropdown -->
      <div class="profile-dropdown">
        <div class="dropdown">
          <button type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="background: none; border: none; padding: 0; cursor: pointer; outline: none; box-shadow: none;">
            @if(Auth::user()->profile_image)
              <img src="{{ asset(Auth::user()->profile_image) }}" style="width: 38px; height: 38px; border-radius: 50%; object-fit: cover; border: 2px solid var(--primary-light); box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
            @else
              <div style="width: 38px; height: 38px; border-radius: 50%; background: var(--primary-gradient); color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 14px; border: 2px solid var(--primary-light);">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
              </div>
            @endif
          </button>

          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown" style="min-width: 220px; border: 1px solid var(--border-light); border-radius: var(--radius-md); box-shadow: var(--shadow-lg); margin-top: 0.75rem !important; padding: 8px 0;">
            <li>
              <h6 class="dropdown-header mb-0" style="font-weight: 600; color: var(--text-primary); padding: 8px 16px;">
                {{ Auth::user()->name }}
              </h6>
              <small class="text-muted" style="font-size: 12px; padding: 0 16px; display: block;">{{ Auth::user()->email }}</small>
            </li>
            <li><hr class="dropdown-divider" style="margin: 8px 0;"></li>
            
            @if(Auth::user()->role === 'admin')
            <li>
              <a class="dropdown-item" href="{{ route('admin.profile.edit') }}" style="padding: 10px 16px; color: var(--text-secondary); border-radius: var(--radius-xs); margin: 0 4px;">
                <i class="fas fa-user-cog me-2" style="width: 16px; color: var(--primary);"></i> My Profile
              </a>
            </li>
            @endif
            
            <li><hr class="dropdown-divider" style="margin: 8px 0;"></li>
            <li>
              <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="dropdown-item text-danger" style="background:none; border:none; width:calc(100% - 8px); text-align:left; cursor:pointer; font-size: 14px; padding: 10px 16px; margin: 0 4px; border-radius: var(--radius-xs);">
                  <i class="fas fa-sign-out-alt me-2" style="width: 16px;"></i> Logout
                </button>
              </form>
            </li>
          </ul>
        </div>
      </div>

    </div>
  </header>

  <!-- Main Content -->
  <main class="container page">
    @yield('content')
  </main>

  <!-- Bottom Navigation (Dynamic based on Role) -->
  <nav class="bottom-nav">
    <ul class="nav-list">
      
      @if(Auth::check() && Auth::user()->role === 'admin')
        <!-- ================= ADMIN MENU ================= -->
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                <span>Home</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                <span>Categories</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.menu-items.index') }}" class="nav-link {{ request()->routeIs('admin.menu-items.*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2M7 2v20M21 15V2v0a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/></svg>
                <span>Menu</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                <span>Orders</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.analytics.index') }}" class="nav-link {{ request()->routeIs('admin.analytics.*') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                <span>Analytics</span>
            </a>
        </li>
      @elseif(Auth::check() && Auth::user()->role === 'staff')
        <!-- ================= STAFF MENU ================= -->
        <li class="nav-item">
            <a href="{{ route('staff.dashboard') }}" class="nav-link {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                <span>Home</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('staff.dashboard') }}" class="nav-link active">
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                <span>Orders</span>
            </a>
        </li>
      @endif

    </ul>
  </nav>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Global Scripts -->
  <script src="{{ asset('js/app.js') }}" defer></script>

  <!-- Page Specific Scripts -->
  @stack('scripts')

  <!-- Modals Stack -->
  @stack('modals')

</body>
</html>