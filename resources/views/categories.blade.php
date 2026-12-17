@extends('layout.master-layout')
@section('content')

<!-- PAGE HERO -->
<section class="page-hero">
  <div class="container">
    <h1>All Categories</h1>
    <p>Browse decorations by your special occasion</p>
    <div class="breadcrumb-custom">
      <a href="index.html">Home</a><i class="bi bi-chevron-right"></i><span>Categories</span>
    </div>
  </div>
</section>

<!-- CATEGORIES GRID -->
<section style="padding:3rem 0">
  <div class="container">
    <div class="row g-4" id="catGrid">
      <!-- Rendered by JS below -->
    </div>
  </div>
</section>

<!-- FOOTER -->


<!-- BOTTOM NAV -->
<div class="bottom-nav">
  <div class="nav-items">
    <div class="nav-item" onclick="location.href='index.html'"><i class="bi bi-house-fill"></i><span>Home</span></div>
    <div class="nav-item active" onclick="location.href='categories.html'"><i class="bi bi-grid-fill"></i><span>Categories</span></div>
    <div class="nav-item" onclick="location.href='cart.html'" style="position:relative">
      <i class="bi bi-bag-fill"></i><span>Cart</span>
      <span class="badge-cart cart-count" style="display:none;position:absolute;top:2px;left:50%">0</span>
    </div>
    <div class="nav-item" onclick="window.open('tel:+919876543210')"><i class="bi bi-telephone-fill"></i><span>Call Us</span></div>
    <div class="nav-item" onclick="window.open('https:wa.me/919876543210')"><i class="bi bi-whatsapp"></i><span>WhatsApp</span></div>
    <div class="nav-item" onclick="location.href='login.html'"><i class="bi bi-person-fill"></i><span>Login</span></div>
  </div>
</div>

<button class="scroll-top-btn" id="scrollTopBtn"><i class="bi bi-chevron-up"></i></button>
<div id="toastContainer" class="toast-container-custom"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
<script>
// Render big category cards
document.addEventListener('DOMContentLoaded', () => {
  const CATS_EXT = [
    { name: "Birthday", icon: "🎂", image: "https://images.unsplash.com/photo-1530103862676-de8c9debad1d?w=400&h=260&fit=crop", count: 48 },
    { name: "Wedding", icon: "💍", image: "https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=400&h=260&fit=crop", count: 32 },
    { name: "Anniversary", icon: "💕", image: "https://images.unsplash.com/photo-1519741497674-611481863552?w=400&h=260&fit=crop", count: 24 },
    { name: "Baby Shower", icon: "🍼", image: "https://images.unsplash.com/photo-1508766917616-d22f3f1eea14?w=400&h=260&fit=crop", count: 18 },
    { name: "Surprise", icon: "🎉", image: "https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=400&h=260&fit=crop", count: 22 },
    { name: "Corporate", icon: "🏢", image: "https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=400&h=260&fit=crop", count: 15 },
    { name: "Festival", icon: "🪔", image: "https://images.unsplash.com/photo-1564121211835-e88c852648ab?w=400&h=260&fit=crop", count: 20 },
    { name: "Kids Party", icon: "🎈", image: "https://images.unsplash.com/photo-1464349153735-7db50ed83c84?w=400&h=260&fit=crop", count: 30 },
    { name: "Romantic", icon: "❤️", image: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=260&fit=crop", count: 16 },
    { name: "Naming Ceremony", icon: "👶", image: "https://images.unsplash.com/photo-1555252333-9f8e92e65df9?w=400&h=260&fit=crop", count: 12 },
    { name: "Graduation", icon: "🎓", image: "https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=400&h=260&fit=crop", count: 9 },
    { name: "New Year", icon: "🎆", image: "https://images.unsplash.com/photo-1467810563316-b5476525c0f9?w=400&h=260&fit=crop", count: 14 },
  ];
  document.getElementById('catGrid').innerHTML = CATS_EXT.map(cat => `
    <div class="col-6 col-md-4 col-lg-3 fade-in">
      <a href="decorations.html?cat=${encodeURIComponent(cat.name)}" style="text-decoration:none">
        <div class="deco-card h-100">
          <div class="deco-card-img" style="height:180px">
            <img src="${cat.image}" alt="${cat.name}">
            <span class="deco-card-badge">${cat.count} setups</span>
          </div>
          <div class="deco-card-body" style="padding:1rem">
            <div style="font-size:2rem;margin-bottom:0.3rem">${cat.icon}</div>
            <div class="deco-card-title" style="font-size:1rem">${cat.name}</div>
            <div style="font-size:0.8rem;color:var(--primary);font-weight:700;margin-top:0.4rem">Explore <i class="bi bi-arrow-right"></i></div>
          </div>
        </div>
      </a>
    </div>
  `).join('');
});
</script>
</body>
</html>

@endsection
