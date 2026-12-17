@extends('layout.master-layout')
@section('content')
<!-- ===== HERO ===== -->
<section class="hero">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 mb-4 mb-lg-0">
        <div class="hero-badge"><i class="bi bi-star-fill"></i> Trusted by 50,000+ Customers</div>
        <h1>Transform Every Moment Into a <span style="color:#fde68a">Masterpiece</span></h1>
        <p>Professional event decoration services for birthdays, weddings, anniversaries & more. Book in minutes, celebrate in style.</p>
        <div class="d-flex gap-3 flex-wrap">
          <a href="decorations.html" class="btn-primary-custom" style="background:#fff;color:var(--primary);font-size:1rem;padding:0.75rem 2rem">
            <i class="bi bi-stars"></i> Explore Packages
          </a>
          <a href="contact.html" class="btn-primary-custom" style="background:rgba(255,255,255,0.15);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,0.3);font-size:1rem;padding:0.75rem 2rem">
            <i class="bi bi-telephone"></i> Call Us
          </a>
        </div>
        <div class="hero-stats">
          <div class="stat"><div class="num">50K+</div><div class="lbl">Happy Clients</div></div>
          <div class="stat"><div class="num">200+</div><div class="lbl">Packages</div></div>
          <div class="stat"><div class="num">15+</div><div class="lbl">Cities</div></div>
          <div class="stat"><div class="num">4.9★</div><div class="lbl">Average Rating</div></div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="hero-img-wrap">
          <img src="https://images.unsplash.com/photo-1530103862676-de8c9debad1d?w=600&h=450&fit=crop" alt="Event Decoration">
          <div class="hero-float-badge badge1">
            <i class="bi bi-calendar-check-fill" style="color:var(--primary)"></i>
            <div class="ftxt"><strong>Easy Booking</strong><span>In just 2 minutes</span></div>
          </div>
          <div class="hero-float-badge badge2">
            <i class="bi bi-shield-check-fill" style="color:#10b981"></i>
            <div class="ftxt"><strong>100% Guaranteed</strong><span>Quality assured</span></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== CATEGORIES ===== -->
<section class="categories-section">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-3">
      <div>
        <span class="section-badge">🎉 Categories</span>
        <h2 class="section-title">Shop by Occasion</h2>
      </div>
      <a href="categories.html" class="btn-outline-custom" style="font-size:0.82rem;padding:0.4rem 1rem">View All</a>
    </div>
    <div class="cat-scroll" id="categoryScroll"></div>
  </div>
</section>

<!-- ===== POPULAR DECORATIONS ===== -->
<section class="decorations-section">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end mb-4">
      <div>
        <span class="section-badge">✨ Popular</span>
        <h2 class="section-title">Trending Decorations</h2>
        <p class="section-sub">Handpicked setups loved by our customers</p>
      </div>
      <a href="decorations.html" class="btn-outline-custom desktop-only" style="font-size:0.82rem;padding:0.4rem 1rem">See All</a>
    </div>
    <div class="row g-0" id="decoGrid"></div>
  </div>
</section>

<!-- ===== WHY CHOOSE US ===== -->
<section class="why-section">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-badge">💎 Why Us</span>
      <h2 class="section-title">Why Choose DecoMagic?</h2>
      <p class="section-sub">We go above and beyond to make your event unforgettable</p>
    </div>
    <div class="row g-4">
      <div class="col-6 col-md-3">
        <div class="why-card">
          <div class="why-icon"><i class="bi bi-lightning-charge-fill"></i></div>
          <h5>Quick Booking</h5>
          <p>Book in under 2 minutes with our streamlined process</p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="why-card">
          <div class="why-icon"><i class="bi bi-award-fill"></i></div>
          <h5>Premium Quality</h5>
          <p>Only the finest materials and skilled decorators</p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="why-card">
          <div class="why-icon"><i class="bi bi-headset"></i></div>
          <h5>24/7 Support</h5>
          <p>We're here around the clock to assist you</p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="why-card">
          <div class="why-icon"><i class="bi bi-shield-check-fill"></i></div>
          <h5>100% Satisfaction</h5>
          <p>Money-back guarantee if you're not happy</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== OFFER BANNER ===== -->
<section style="padding:3rem 0;background:var(--gradient)">
  <div class="container">
    <div class="row align-items-center text-white text-center text-md-start">
      <div class="col-md-8 mb-3 mb-md-0">
        <h3 style="font-family:'Playfair Display',serif;font-size:2rem;margin-bottom:0.5rem">🎁 First Booking? Get 20% Off!</h3>
        <p style="opacity:0.9;margin:0">Use code <strong>DECO20</strong> at checkout. Valid for new customers only.</p>
      </div>
      <div class="col-md-4 text-md-end">
        <a href="decorations.html" style="background:#fff;color:var(--primary);border-radius:50px;padding:0.85rem 2.5rem;font-weight:800;display:inline-block;transition:all 0.3s" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">Book Now</a>
      </div>
    </div>
  </div>
</section>

<!-- ===== TESTIMONIALS ===== -->
<section class="reviews-section">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-badge">💬 Reviews</span>
      <h2 class="section-title">What Customers Say</h2>
      <p class="section-sub">Real reviews from our happy customers</p>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="review-card">
          <span class="quote-icon">"</span>
          <div class="d-flex align-items-center gap-3">
            <img src="https://api.dicebear.com/7.x/initials/svg?seed=Priya&backgroundColor=7c3aed&textColor=ffffff" class="review-avatar" alt="Priya">
            <div><div class="review-name">Priya Sharma</div><div class="review-loc">Mumbai</div></div>
          </div>
          <div class="review-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
          <p class="review-text">The birthday decoration was absolutely stunning! Every detail was perfect. The team was professional and set everything up in time. Highly recommend!</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="review-card">
          <span class="quote-icon">"</span>
          <div class="d-flex align-items-center gap-3">
            <img src="https://api.dicebear.com/7.x/initials/svg?seed=Rahul&backgroundColor=ec4899&textColor=ffffff" class="review-avatar" alt="Rahul">
            <div><div class="review-name">Rahul Mehta</div><div class="review-loc">Delhi</div></div>
          </div>
          <div class="review-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i></div>
          <p class="review-text">Booked the floral anniversary setup and my wife was in tears of joy! The decor was beyond expectations. Will definitely book again for our next anniversary.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="review-card">
          <span class="quote-icon">"</span>
          <div class="d-flex align-items-center gap-3">
            <img src="https://api.dicebear.com/7.x/initials/svg?seed=Ananya&backgroundColor=5b21b6&textColor=ffffff" class="review-avatar" alt="Ananya">
            <div><div class="review-name">Ananya Gupta</div><div class="review-loc">Bangalore</div></div>
          </div>
          <div class="review-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
          <p class="review-text">Amazing service for our baby shower! The pastel theme setup looked like a Pinterest dream. Everyone at the party loved it. 100% worth every rupee!</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== FOOTER ===== -->


<!-- ===== BOTTOM NAV (Mobile) ===== -->
<div class="bottom-nav">
  <div class="nav-items">
    <div class="nav-item active" data-page="index.html" onclick="location.href='index.html'">
      <i class="bi bi-house-fill"></i><span>Home</span>
    </div>
    <div class="nav-item" data-page="categories.html" onclick="location.href='categories.html'">
      <i class="bi bi-grid-fill"></i><span>Categories</span>
    </div>
    <div class="nav-item" data-page="cart.html" onclick="location.href='cart.html'" style="position:relative">
      <i class="bi bi-bag-fill"></i><span>Cart</span>
      <span class="badge-cart cart-count" style="display:none;position:absolute;top:2px;left:50%">0</span>
    </div>
    <div class="nav-item" onclick="window.open('tel:+919876543210')">
      <i class="bi bi-telephone-fill"></i><span>Call Us</span>
    </div>
    <div class="nav-item" onclick="window.open('https:wa.me/919876543210')">
      <i class="bi bi-whatsapp"></i><span>WhatsApp</span>
    </div>
    <div class="nav-item" data-page="login.html" onclick="location.href='login.html'">
      <i class="bi bi-person-fill"></i><span>Login</span>
    </div>
  </div>
</div>

<!-- Scroll Top -->
<button class="scroll-top-btn" id="scrollTopBtn"><i class="bi bi-chevron-up"></i></button>

<div id="toastContainer" class="toast-container-custom"></div>

@endsection
