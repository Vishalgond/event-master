
@extends('layout.master-layout')
@section('content')
<!-- PROFILE SECTION -->
<section class="profile-section" id="profileSection">
  <div class="container" style="max-width:700px">
    <!-- Header Card -->
    <div class="profile-header-card">
      <img src="" alt="Avatar" id="profileAvatar" class="profile-avatar">
      <div class="profile-name" id="profileName">Loading...</div>
      <div class="profile-email" id="profileEmail"></div>
      <div style="margin-top:1rem">
        <span style="background:rgba(255,255,255,0.2);border-radius:50px;padding:0.3rem 1rem;font-size:0.82rem;font-weight:700">⭐ Premium Member</span>
      </div>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4 profile-stats-row">
      <div class="col-4">
        <div class="profile-stat-card">
          <div class="num" id="profileOrders">0</div>
          <div class="lbl">Total Orders</div>
        </div>
      </div>
      <div class="col-4">
        <div class="profile-stat-card">
          <div class="num" id="profileSaved">0</div>
          <div class="lbl">Saved</div>
        </div>
      </div>
      <div class="col-4">
        <div class="profile-stat-card">
          <div class="num">4.9</div>
          <div class="lbl">Avg Rating</div>
        </div>
      </div>
    </div>

    <!-- Menu -->
    <div class="profile-menu-card">
      <div class="profile-menu-item">
        <i class="bi bi-receipt"></i>
        <div class="menu-text">
          <strong>My Orders</strong>
          <span>View all bookings & status</span>
        </div>
        <i class="bi bi-chevron-right chevron"></i>
      </div>
      <div class="profile-menu-item">
        <i class="bi bi-heart-fill"></i>
        <div class="menu-text">
          <strong>Saved Decorations</strong>
          <span>Your wishlist</span>
        </div>
        <i class="bi bi-chevron-right chevron"></i>
      </div>
      <div class="profile-menu-item">
        <i class="bi bi-geo-alt-fill"></i>
        <div class="menu-text">
          <strong>Saved Addresses</strong>
          <span>Manage delivery locations</span>
        </div>
        <i class="bi bi-chevron-right chevron"></i>
      </div>
      <div class="profile-menu-item">
        <i class="bi bi-person-gear"></i>
        <div class="menu-text">
          <strong>Edit Profile</strong>
          <span>Update your information</span>
        </div>
        <i class="bi bi-chevron-right chevron"></i>
      </div>
      <div class="profile-menu-item">
        <i class="bi bi-bell"></i>
        <div class="menu-text">
          <strong>Notifications</strong>
          <span>Manage your alerts</span>
        </div>
        <i class="bi bi-chevron-right chevron"></i>
      </div>
      <div class="profile-menu-item">
        <i class="bi bi-headset"></i>
        <div class="menu-text">
          <strong>Help & Support</strong>
          <span>Get help anytime</span>
        </div>
        <i class="bi bi-chevron-right chevron"></i>
      </div>
      <div class="profile-menu-item danger" id="profileLogoutBtn" style="cursor:pointer">
        <i class="bi bi-box-arrow-right"></i>
        <div class="menu-text">
          <strong>Logout</strong>
          <span>Sign out of your account</span>
        </div>
        <i class="bi bi-chevron-right chevron"></i>
      </div>
    </div>

    <!-- App promo -->
    <div style="background:var(--gradient);border-radius:var(--radius);padding:1.5rem;text-align:center;color:#fff;margin-top:1.5rem">
      <div style="font-size:2rem;margin-bottom:0.5rem">📱</div>
      <h5 style="margin-bottom:0.3rem">Download Our App</h5>
      <p style="opacity:0.85;font-size:0.85rem;margin-bottom:1rem">Get exclusive app-only deals and track your orders in real-time</p>
      <div style="display:flex;gap:0.6rem;justify-content:center">
        <button style="background:rgba(255,255,255,0.2);border:1px solid rgba(255,255,255,0.3);color:#fff;border-radius:10px;padding:0.5rem 1.2rem;font-weight:700;cursor:pointer;font-size:0.82rem"><i class="bi bi-apple"></i> App Store</button>
        <button style="background:rgba(255,255,255,0.2);border:1px solid rgba(255,255,255,0.3);color:#fff;border-radius:10px;padding:0.5rem 1.2rem;font-weight:700;cursor:pointer;font-size:0.82rem"><i class="bi bi-google-play"></i> Play Store</button>
      </div>
    </div>
  </div>
</section>

<div class="bottom-nav">
  <div class="nav-items">
    <div class="nav-item" onclick="location.href='index.html'"><i class="bi bi-house-fill"></i><span>Home</span></div>
    <div class="nav-item" onclick="location.href='categories.html'"><i class="bi bi-grid-fill"></i><span>Categories</span></div>
    <div class="nav-item" onclick="location.href='cart.html'" style="position:relative">
      <i class="bi bi-bag-fill"></i><span>Cart</span>
      <span class="badge-cart cart-count" style="display:none;position:absolute;top:2px;left:50%">0</span>
    </div>
    <div class="nav-item" onclick="window.open('tel:+919876543210')"><i class="bi bi-telephone-fill"></i><span>Call Us</span></div>
    <div class="nav-item" onclick="window.open('https:wa.me/919876543210')"><i class="bi bi-whatsapp"></i><span>WhatsApp</span></div>
    <div class="nav-item active" onclick="location.href='profile.html'"><i class="bi bi-person-fill"></i><span>Profile</span></div>
  </div>
</div>

<div id="toastContainer" class="toast-container-custom"></div>
@endsection
