@extends('layout.master-layout')
@section('content')

<!-- PAGE HERO -->
<section class="page-hero">
  <div class="container">
    <h1>All Decorations</h1>
    <p>Find the perfect setup for your special occasion</p>
    <div class="breadcrumb-custom">
      <a href="index.html">Home</a><i class="bi bi-chevron-right"></i><span>Decorations</span>
    </div>
  </div>
</section>

<!-- MAIN CONTENT -->
<section style="padding:2.5rem 0;min-height:60vh">
  <div class="container">
    <!-- Filter Bar -->
    <div class="filter-bar">
      <span style="font-weight:700;font-size:0.9rem;color:var(--text);white-space:nowrap">Filter:</span>
      <button class="filter-btn active" data-filter="all">All</button>
      <button class="filter-btn" data-filter="Birthday">Birthday</button>
      <button class="filter-btn" data-filter="Wedding">Wedding</button>
      <button class="filter-btn" data-filter="Anniversary">Anniversary</button>
      <button class="filter-btn" data-filter="Baby Shower">Baby Shower</button>
      <button class="filter-btn" data-filter="Corporate">Corporate</button>
      <button class="filter-btn" data-filter="Surprise">Surprise</button>
    </div>
    <!-- Sort + Results -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <span style="color:var(--text-muted);font-size:0.9rem">Showing <strong id="resultCount">8</strong> decorations</span>
      <select style="border:2px solid var(--border);border-radius:var(--radius-pill);padding:0.3rem 1rem;font-size:0.85rem;outline:none;color:var(--text);background:#fff">
        <option>Sort: Popular</option>
        <option>Price: Low to High</option>
        <option>Price: High to Low</option>
        <option>Rating</option>
      </select>
    </div>
    <!-- Grid -->
    <div class="row g-3" id="decoGrid"></div>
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
    <div class="nav-item active" onclick="location.href='login.html'"><i class="bi bi-person-fill"></i><span>Login</span></div>
  </div>
</div>

<button class="scroll-top-btn" id="scrollTopBtn"><i class="bi bi-chevron-up"></i></button>
<div id="toastContainer" class="toast-container-custom"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
<script>
// Override renderDecoCards to add detail link
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      const count = this.getAttribute('data-filter') === 'all' ? 8 : Math.floor(Math.random()*5)+2;
      document.getElementById('resultCount').textContent = count;
    });
  });
});
</script>
</body>
</html>

@endsection
