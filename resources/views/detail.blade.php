@extends('layout.master-layout')
@section('content')
<!-- DETAIL SECTION -->
<section class="detail-section" id="detailSection">
  <div class="container">
    <!-- Breadcrumb -->
    <nav style="font-size:0.85rem;color:var(--text-muted);margin-bottom:1.5rem">
      <a href="index.html" style="color:var(--primary)">Home</a> &rsaquo;
      <a href="decorations.html" style="color:var(--primary)">Decorations</a> &rsaquo;
      <span id="detailCategory">Birthday</span>
    </nav>

    <div class="row g-4">
      <!-- Images -->
      <div class="col-lg-7">
        <img src="" alt="" id="detailMainImg" class="detail-main-img mb-3">
        <div class="d-flex gap-2 flex-wrap">
          <img src="https://images.unsplash.com/photo-1530103862676-de8c9debad1d?w=120&h=80&fit=crop" class="detail-thumb active" onclick="document.getElementById('detailMainImg').src=this.src">
          <img src="https://images.unsplash.com/photo-1527529482837-4698179dc6ce?w=120&h=80&fit=crop" class="detail-thumb" onclick="document.getElementById('detailMainImg').src=this.src">
          <img src="https://images.unsplash.com/photo-1464349153735-7db50ed83c84?w=120&h=80&fit=crop" class="detail-thumb" onclick="document.getElementById('detailMainImg').src=this.src">
          <img src="https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=120&h=80&fit=crop" class="detail-thumb" onclick="document.getElementById('detailMainImg').src=this.src">
        </div>
      </div>

      <!-- Info -->
      <div class="col-lg-5">
        <h1 id="detailTitle" style="font-size:1.7rem;margin-bottom:0.5rem"></h1>
        <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1rem;flex-wrap:wrap">
          <div class="deco-rating" style="font-size:0.95rem">
            <i class="bi bi-star-fill"></i> <span id="detailRating"></span>
            <span style="color:var(--text-muted)">(<span id="detailReviews"></span> reviews)</span>
          </div>
          <span style="background:var(--gradient-soft);color:var(--primary);font-size:0.8rem;font-weight:700;padding:0.2rem 0.8rem;border-radius:50px">Verified</span>
        </div>
        <div style="color:var(--text-muted);font-size:0.88rem;margin-bottom:1rem">
          <i class="bi bi-geo-alt-fill" style="color:var(--pink)"></i> <span id="detailCity"></span>
          &nbsp;•&nbsp; <i class="bi bi-clock" style="color:var(--primary)"></i> Setup in 2-3 hours
        </div>

        <div class="detail-price-box">
          <div style="opacity:0.85;font-size:0.85rem">Starting from</div>
          <div class="price">₹<span id="detailPrice"></span></div>
          <div style="opacity:0.8;font-size:0.82rem">per setup • All inclusive</div>
        </div>

        <div class="d-flex gap-3 mb-3 flex-wrap">
          <button class="btn-primary-custom" style="flex:1;justify-content:center;padding:0.9rem" id="detailAddCart">
            <i class="bi bi-cart-plus"></i> Add to Cart
          </button>
          <button class="btn-outline-custom" style="padding:0.9rem 1.2rem" onclick="window.open('https://wa.me/919876543210')">
            <i class="bi bi-whatsapp"></i>
          </button>
          <button class="btn-outline-custom" style="padding:0.9rem 1.2rem" onclick="navigator.share ? navigator.share({title:'DecoMagic',url:window.location.href}) : showToast('Link copied!','success')">
            <i class="bi bi-share"></i>
          </button>
        </div>

        <!-- Features -->
        <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--shadow);padding:1.2rem;margin-bottom:1rem">
          <h6 style="font-weight:800;margin-bottom:0.8rem">What's Included</h6>
          <ul class="detail-features">
            <li><i class="bi bi-check-circle-fill"></i> Premium balloon arrangement</li>
            <li><i class="bi bi-check-circle-fill"></i> Theme backdrop setup</li>
            <li><i class="bi bi-check-circle-fill"></i> LED fairy lights</li>
            <li><i class="bi bi-check-circle-fill"></i> Flower garlands & table decor</li>
            <li><i class="bi bi-check-circle-fill"></i> Professional team & tools</li>
            <li><i class="bi bi-check-circle-fill"></i> 2-hour setup & cleaning included</li>
          </ul>
        </div>

        <!-- Contact -->
        <div style="background:var(--gradient-soft);border-radius:var(--radius);padding:1rem;font-size:0.88rem">
          <i class="bi bi-info-circle" style="color:var(--primary)"></i>
          Need customization? <a href="contact.html" style="color:var(--primary);font-weight:700">Contact us</a> for a personalized quote.
        </div>
      </div>
    </div>

    <!-- Description -->
    <div class="row mt-4">
      <div class="col-lg-7">
        <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--shadow);padding:1.5rem">
          <h4 style="margin-bottom:1rem">About This Package</h4>
          <p style="color:var(--text-muted);line-height:1.8">Transform your celebration with our stunning decoration setup. Our expert team will create a magical atmosphere that your guests will remember for years to come. We use premium quality materials and ensure every detail is perfect.</p>
          <p style="color:var(--text-muted);line-height:1.8;margin-top:0.8rem">From elegant balloon arrangements to beautiful floral displays, we bring your vision to life. Our decorators are highly trained professionals with years of experience in creating breathtaking event spaces.</p>
        </div>
      </div>
      <div class="col-lg-5 mt-3 mt-lg-0">
        <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--shadow);padding:1.5rem">
          <h5 style="margin-bottom:1rem">Booking Info</h5>
          <div style="font-size:0.88rem;display:flex;flex-direction:column;gap:0.8rem">
            <div style="display:flex;justify-content:space-between"><span style="color:var(--text-muted)">Advance Payment</span><strong>30% only</strong></div>
            <div style="display:flex;justify-content:space-between"><span style="color:var(--text-muted)">Cancellation</span><strong style="color:#10b981">Free till 24hrs</strong></div>
            <div style="display:flex;justify-content:space-between"><span style="color:var(--text-muted)">Setup Time</span><strong>2-3 hours</strong></div>
            <div style="display:flex;justify-content:space-between"><span style="color:var(--text-muted)">Experience</span><strong>8+ years</strong></div>
          </div>
          <a href="contact.html" class="btn-primary-custom mt-3" style="width:100%;justify-content:center;padding:0.75rem">
            <i class="bi bi-calendar-check"></i> Book Consultation
          </a>
        </div>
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
    <div class="nav-item" onclick="window.open('https://wa.me/919876543210')"><i class="bi bi-whatsapp"></i><span>WhatsApp</span></div>
    <div class="nav-item" onclick="location.href='login.html'"><i class="bi bi-person-fill"></i><span>Login</span></div>
  </div>
</div>

<button class="scroll-top-btn" id="scrollTopBtn"><i class="bi bi-chevron-up"></i></button>
<div id="toastContainer" class="toast-container-custom"></div>


@endsection
