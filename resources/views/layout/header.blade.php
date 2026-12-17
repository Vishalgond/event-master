

<!-- ===== MOBILE DRAWER ===== -->
<div class="mobile-drawer" id="mobileDrawer">
  <div class="mobile-drawer-header">
    <button class="mobile-drawer-close" id="drawerClose"><i class="bi bi-x-lg"></i></button>
    <h3>🎀 DecoMagic</h3>
    <p id="drawerUserGreeting">Plan your perfect event!</p>
  </div>
  <nav class="drawer-nav">
    <a href="{{ route('index') }}" data-page="index.html" class="active"><i class="bi bi-house-fill"></i> Home</a>
    <a href="{{route('category')}}" data-page="categories.html"><i class="bi bi-grid-fill"></i> Categories</a>
    <a href="{{route('decoration')}}" data-page="decorations.html"><i class="bi bi-stars"></i> Decorations</a>
    <a href="{{route('about')}}" data-page="about.html"><i class="bi bi-info-circle-fill"></i> About Us</a>
    <a href="{{route('contact')}}" data-page="contact.html"><i class="bi bi-telephone-fill"></i> Contact</a>
    <a href="{{route('login')}}" data-page="login.html" class="auth-login-btn"><i class="bi bi-person-fill"></i> Login / Signup</a>
    <a href="{{ route('profile') }}" data-page="profile.html" class="auth-user-menu" style="display:none"><i class="bi bi-person-circle"></i> My Profile</a>
    <a href="#" class="auth-logout-btn logout-trigger" style="display:none"><i class="bi bi-box-arrow-right"></i> Logout</a>
  </nav>
</div>
<div class="drawer-overlay" id="drawerOverlay"></div>

<!-- ===== MOBILE HEADER ===== -->
<header class="mobile-header" id="mobileHeader">
  <div class="mobile-header-top">
    <button class="hamburger" id="hamburgerBtn"><i class="bi bi-list"></i></button>
    <div class="logo-center">🎀 DecoMagic</div>
    <button class="cart-btn" id="mobileCartBtn">
      <i class="bi bi-bag"></i>
      <span class="badge-cart cart-count" style="display:none">0</span>
    </button>
  </div>
  <div class="mobile-search-bar">
    <i class="bi bi-geo-alt-fill" style="color:var(--primary);font-size:1rem"></i>
    <select class="city-select">
      <option>Mumbai</option><option>Delhi</option><option>Bangalore</option>
      <option>Hyderabad</option><option>Pune</option><option>Chennai</option>
    </select>
    <div class="search-divider"></div>
    <input type="text" placeholder='Search "Birthday"'>
    <button class="search-arrow-btn"><i class="bi bi-search"></i></button>
  </div>
</header>

<!-- ===== DESKTOP NAVBAR ===== -->
<nav class="desktop-navbar navbar navbar-expand-md" id="desktopNav">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="{{route('index')}}">
      <span style="font-size:1.8rem">🎀</span>
      <span>DecoMagic</span>
    </a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#desktopMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="desktopMenu">
      <ul class="navbar-nav mx-auto gap-1">
        <li class="nav-item"><a class="nav-link active" href="{{route('index')}}" data-page="index.html">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('category') }}" data-page="categories.html">Categories</a></li>
        <li class="nav-item"><a class="nav-link" href="{{route('decoration')}}" data-page="decorations.html">Decorations</a></li>
        <li class="nav-item"><a class="nav-link" href="{{route('about')}}" data-page="about.html">About</a></li>
        <li class="nav-item"><a class="nav-link" href="{{route('contact')}}" data-page="contact.html">Contact</a></li>
      </ul>
      <div class="d-flex align-items-center gap-3">
        <div class="nav-search">
          <input type="text" placeholder="Search decorations...">
        </div>
        <a href="{{ route('cart') }}" class="cart-icon position-relative text-decoration-none">
          <i class="bi bi-bag"></i>
          <span class="badge-cart cart-count" style="display:none">0</span>
        </a>
        <a href="{{ route('login') }}" class="btn-primary-custom auth-login-btn" style="font-size:0.85rem;padding:0.5rem 1.2rem">
          <i class="bi bi-person"></i> Login
        </a>
        <div class="auth-user-menu d-flex align-items-center gap-2" style="display:none!important">
          <a href="{{route('profile')}}" style="font-weight:700;color:var(--primary);font-size:0.9rem"><i class="bi bi-person-circle"></i> <span class="auth-user-name"></span></a>
          <a href="#" class="btn-outline-custom auth-logout-btn logout-trigger" style="font-size:0.82rem;padding:0.4rem 1rem;display:none">Logout</a>
        </div>
      </div>
    </div>
  </div>
</nav>
