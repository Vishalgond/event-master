@extends('layout.master-layout')
@section('content')
<!-- ABOUT HERO -->
<section class="about-hero">
  <div class="container">
    <span class="hero-badge">🎀 Our Story</span>
    <h1>Crafting Memories Since 2015</h1>
    <p>We believe every celebration deserves to be extraordinary. From intimate birthdays to grand weddings, we bring your vision to life with passion and precision.</p>
  </div>
</section>

<!-- STORY -->
<section class="about-content">
  <div class="container">
    <div class="row align-items-center g-5 mb-5">
      <div class="col-md-6">
        <span class="section-badge">Our Story</span>
        <h2 class="section-title" style="margin-top:0.5rem">From a Passion to a Platform</h2>
        <p style="color:var(--text-muted);line-height:1.8;margin-bottom:1rem">DecoMagic was born from a simple belief — every milestone in life deserves to be celebrated beautifully. Founded in 2015 by a team of creative event designers in Mumbai, we started with just 3 packages and 2 cities.</p>
        <p style="color:var(--text-muted);line-height:1.8;margin-bottom:1.5rem">Today, we serve 15+ cities across India, have decorated over 50,000 events, and work with a network of 500+ skilled decorators. Our platform makes professional event decoration accessible, affordable, and effortless.</p>
        <div class="row g-3">
          <div class="col-6">
            <div style="background:var(--gradient-soft);border-radius:var(--radius);padding:1rem;text-align:center">
              <div style="font-size:2rem;font-weight:800;color:var(--primary);font-family:'Playfair Display',serif">50K+</div>
              <div style="font-size:0.82rem;color:var(--text-muted)">Events Decorated</div>
            </div>
          </div>
          <div class="col-6">
            <div style="background:var(--gradient-soft);border-radius:var(--radius);padding:1rem;text-align:center">
              <div style="font-size:2rem;font-weight:800;color:var(--pink);font-family:'Playfair Display',serif">15+</div>
              <div style="font-size:0.82rem;color:var(--text-muted)">Cities Served</div>
            </div>
          </div>
          <div class="col-6">
            <div style="background:var(--gradient-soft);border-radius:var(--radius);padding:1rem;text-align:center">
              <div style="font-size:2rem;font-weight:800;color:var(--primary);font-family:'Playfair Display',serif">500+</div>
              <div style="font-size:0.82rem;color:var(--text-muted)">Expert Decorators</div>
            </div>
          </div>
          <div class="col-6">
            <div style="background:var(--gradient-soft);border-radius:var(--radius);padding:1rem;text-align:center">
              <div style="font-size:2rem;font-weight:800;color:var(--pink);font-family:'Playfair Display',serif">4.9★</div>
              <div style="font-size:0.82rem;color:var(--text-muted)">Average Rating</div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <img src="https://images.unsplash.com/photo-1519741497674-611481863552?w=600&h=450&fit=crop" class="about-img w-100" alt="About DecoMagic">
      </div>
    </div>

    <!-- Mission -->
    <div style="background:var(--gradient);border-radius:var(--radius);padding:3rem;color:#fff;text-align:center;margin-bottom:4rem">
      <h2 style="font-size:2rem;margin-bottom:1rem">Our Mission</h2>
      <p style="max-width:600px;margin:0 auto;opacity:0.9;line-height:1.8;font-size:1.05rem">To make every celebration extraordinary by connecting people with talented decorators, offering transparent pricing, and delivering a seamless experience from booking to breakdown.</p>
    </div>

    <!-- Team -->
    <div class="text-center mb-4">
      <span class="section-badge">👥 Our Team</span>
      <h2 class="section-title">Meet the Founders</h2>
    </div>
    <div class="row g-4 justify-content-center">
      <div class="col-6 col-md-3">
        <div class="team-card">
          <img src="https://api.dicebear.com/7.x/initials/svg?seed=Anika&backgroundColor=7c3aed&textColor=ffffff" alt="Anika">
          <h5>Anika Sharma</h5>
          <span>Founder & CEO</span>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="team-card">
          <img src="https://api.dicebear.com/7.x/initials/svg?seed=Rohit&backgroundColor=ec4899&textColor=ffffff" alt="Rohit">
          <h5>Rohit Verma</h5>
          <span>Head of Design</span>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="team-card">
          <img src="https://api.dicebear.com/7.x/initials/svg?seed=Priya&backgroundColor=5b21b6&textColor=ffffff" alt="Priya">
          <h5>Priya Kapoor</h5>
          <span>Operations Lead</span>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="team-card">
          <img src="https://api.dicebear.com/7.x/initials/svg?seed=Karan&backgroundColor=a78bfa&textColor=ffffff" alt="Karan">
          <h5>Karan Mehta</h5>
          <span>Tech & Growth</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- VALUES -->
<section style="padding:4rem 0;background:var(--gradient-soft)">
  <div class="container">
    <div class="text-center mb-4">
      <span class="section-badge">💫 Our Values</span>
      <h2 class="section-title">What Drives Us</h2>
    </div>
    <div class="row g-4">
      <div class="col-md-4"><div class="why-card"><div class="why-icon"><i class="bi bi-heart-fill"></i></div><h5>Passion First</h5><p>Every decoration is a labor of love. We pour creativity and care into every setup.</p></div></div>
      <div class="col-md-4"><div class="why-card"><div class="why-icon"><i class="bi bi-people-fill"></i></div><h5>Customer Centric</h5><p>Your satisfaction is our priority. We listen, adapt, and always deliver more than expected.</p></div></div>
      <div class="col-md-4"><div class="why-card"><div class="why-icon"><i class="bi bi-gem"></i></div><h5>Quality Always</h5><p>We never compromise on quality. From materials to execution, we maintain the highest standards.</p></div></div>
    </div>
  </div>
</section>

<!-- FOOTER -->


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
    <div class="nav-item" onclick="location.href='login.html'"><i class="bi bi-person-fill"></i><span>Login</span></div>
  </div>
</div>

<button class="scroll-top-btn" id="scrollTopBtn"><i class="bi bi-chevron-up"></i></button>
<div id="toastContainer" class="toast-container-custom"></div>

@endsection