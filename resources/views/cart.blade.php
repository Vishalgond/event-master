@extends('layout.master-layout')
@section('content')
<!-- PAGE HERO -->
<section class="page-hero">
  <div class="container">
    <h1>🛒 My Cart</h1>
    <p>Review your selected decoration packages</p>
  </div>
</section>

<!-- CART SECTION -->
<section class="cart-section">
  <div class="container">
    <!-- EMPTY STATE -->
    <div id="cartEmpty" style="display:none">
      <div class="empty-cart">
        <i class="bi bi-bag-x"></i>
        <h3>Your cart is empty!</h3>
        <p>Looks like you haven't added any decoration packages yet.</p>
        <a href="decorations.html" class="btn-primary-custom" style="font-size:1rem;padding:0.8rem 2.5rem">
          <i class="bi bi-stars"></i> Explore Decorations
        </a>
      </div>
    </div>

    <!-- CART CONTENT -->
    <div id="cartSummary">
      <div class="row">
        <div class="col-lg-8">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 style="font-size:1.2rem;margin:0">Cart Items (<span id="cartItemCount">0</span>)</h4>
            <a href="decorations.html" style="color:var(--primary);font-size:0.88rem;font-weight:700"><i class="bi bi-plus"></i> Add More</a>
          </div>
          <div id="cartItems"></div>
          <!-- Promo Code -->
          <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--shadow);padding:1.2rem;margin-top:1rem">
            <div style="font-weight:700;font-size:0.9rem;margin-bottom:0.7rem"><i class="bi bi-tag" style="color:var(--primary)"></i> Apply Promo Code</div>
            <div style="display:flex;gap:0.6rem">
              <input type="text" placeholder="Enter code (DECO20)" style="flex:1;border:2px solid var(--border);border-radius:var(--radius-pill);padding:0.5rem 1rem;font-size:0.88rem;outline:none">
              <button onclick="showToast('Promo code DECO20 applied! 20% off','success')" style="background:var(--gradient);color:#fff;border:none;border-radius:var(--radius-pill);padding:0.5rem 1.2rem;font-weight:700;cursor:pointer;font-size:0.85rem">Apply</button>
            </div>
          </div>
        </div>
        <div class="col-lg-4 mt-4 mt-lg-0">
          <div class="cart-summary">
            <h4>Order Summary</h4>
            <div class="summary-row"><span>Subtotal</span><span id="cartSubtotal">₹0</span></div>
            <div class="summary-row"><span>GST (5%)</span><span id="cartTax">₹0</span></div>
            <div class="summary-row"><span>Delivery / Setup</span><span style="color:#10b981;font-weight:700">FREE</span></div>
            <div class="summary-row summary-total"><span>Total</span><span id="cartTotal">₹0</span></div>
            <button class="btn-checkout" id="checkoutBtn">
              <i class="bi bi-calendar-check"></i> Confirm Booking
            </button>
            <div style="text-align:center;font-size:0.78rem;color:var(--text-muted);margin-top:0.8rem">
              <i class="bi bi-shield-check" style="color:#10b981"></i> Secure booking • 100% refund guarantee
            </div>
            <div style="text-align:center;margin-top:0.8rem">
              <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/24/Paytm_Logo_%28standalone%29.svg/200px-Paytm_Logo_%28standalone%29.svg.png" height="18" style="filter:grayscale(1);opacity:0.5;margin:0 4px" alt="Paytm">
              <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/e1/UPI-Logo-vector.svg/200px-UPI-Logo-vector.svg.png" height="18" style="filter:grayscale(1);opacity:0.5;margin:0 4px" alt="UPI">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>



<div class="bottom-nav">
  <div class="nav-items">
    <div class="nav-item" onclick="location.href='index.html'"><i class="bi bi-house-fill"></i><span>Home</span></div>
    <div class="nav-item" onclick="location.href='categories.html'"><i class="bi bi-grid-fill"></i><span>Categories</span></div>
    <div class="nav-item active" onclick="location.href='cart.html'" style="position:relative">
      <i class="bi bi-bag-fill"></i><span>Cart</span>
    </div>
    <div class="nav-item" onclick="window.open('tel:+919876543210')"><i class="bi bi-telephone-fill"></i><span>Call Us</span></div>
    <div class="nav-item" onclick="window.open('https://wa.me/919876543210')"><i class="bi bi-whatsapp"></i><span>WhatsApp</span></div>
    <div class="nav-item" onclick="location.href='login.html'"><i class="bi bi-person-fill"></i><span>Login</span></div>
  </div>
</div>

<button class="scroll-top-btn" id="scrollTopBtn"><i class="bi bi-chevron-up"></i></button>
<div id="toastContainer" class="toast-container-custom"></div>



@endsection
