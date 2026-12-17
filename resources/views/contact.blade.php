@extends('layout.master-layout')
@section('content')
<!-- CONTACT HERO -->
<section class="contact-hero">
  <div class="container">
    <span class="hero-badge">📞 Get in Touch</span>
    <h1 style="font-size:2.5rem;margin-top:0.5rem">We'd Love to Hear From You</h1>
    <p>Have questions? We're here to help you plan your perfect event.</p>
  </div>
</section>

<!-- CONTACT SECTION -->
<section class="contact-section">
  <div class="container">
    <div class="row g-4">
      <!-- Info Cards -->
      <div class="col-lg-4">
        <div class="contact-info-card">
          <div class="contact-icon"><i class="bi bi-telephone-fill"></i></div>
          <div>
            <h6 style="font-weight:800;margin-bottom:0.3rem">Call Us</h6>
            <p style="color:var(--text-muted);font-size:0.88rem;margin:0">+91 98765 43210<br>+91 87654 32109</p>
            <a href="tel:+919876543210" style="color:var(--primary);font-size:0.82rem;font-weight:700;margin-top:0.3rem;display:block">Call Now →</a>
          </div>
        </div>
        <div class="contact-info-card">
          <div class="contact-icon" style="background:linear-gradient(135deg,#ec4899,#f9a8d4)"><i class="bi bi-envelope-fill"></i></div>
          <div>
            <h6 style="font-weight:800;margin-bottom:0.3rem">Email Us</h6>
            <p style="color:var(--text-muted);font-size:0.88rem;margin:0">hello@decomagic.in<br>support@decomagic.in</p>
            <a href="mailto:hello@decomagic.in" style="color:var(--primary);font-size:0.82rem;font-weight:700;margin-top:0.3rem;display:block">Send Email →</a>
          </div>
        </div>
        <div class="contact-info-card">
          <div class="contact-icon" style="background:linear-gradient(135deg,#25D366,#128C7E)"><i class="bi bi-whatsapp"></i></div>
          <div>
            <h6 style="font-weight:800;margin-bottom:0.3rem">WhatsApp</h6>
            <p style="color:var(--text-muted);font-size:0.88rem;margin:0">Quick response guaranteed<br>Available 9AM - 9PM</p>
            <a href="https://wa.me/919876543210" target="_blank" style="color:#25D366;font-size:0.82rem;font-weight:700;margin-top:0.3rem;display:block">Chat Now →</a>
          </div>
        </div>
        <div class="contact-info-card">
          <div class="contact-icon" style="background:linear-gradient(135deg,#f59e0b,#ef4444)"><i class="bi bi-geo-alt-fill"></i></div>
          <div>
            <h6 style="font-weight:800;margin-bottom:0.3rem">Head Office</h6>
            <p style="color:var(--text-muted);font-size:0.88rem;margin:0">123, Decoration Street<br>Bandra West, Mumbai 400050</p>
          </div>
        </div>
      </div>

      <!-- Form -->
      <div class="col-lg-8">
        <div class="contact-form-card">
          <h3 style="margin-bottom:0.3rem">Send Us a Message</h3>
          <p style="color:var(--text-muted);font-size:0.88rem;margin-bottom:1.5rem">We'll get back to you within 24 hours</p>
          <form id="contactForm">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Your Name *</label>
                <div class="input-group-custom">
                  <i class="bi bi-person"></i>
                  <input type="text" class="form-control-custom" placeholder="Full name" required>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email *</label>
                <div class="input-group-custom">
                  <i class="bi bi-envelope"></i>
                  <input type="email" class="form-control-custom" placeholder="your@email.com" required>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Phone</label>
                <div class="input-group-custom">
                  <i class="bi bi-telephone"></i>
                  <input type="tel" class="form-control-custom" placeholder="+91 98765 43210">
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Event Type</label>
                <select class="form-control-custom" style="border:2px solid var(--border);border-radius:var(--radius-sm);padding:0.7rem 1rem;width:100%;outline:none;background:#faf8ff">
                  <option>Select event type</option>
                  <option>Birthday Party</option>
                  <option>Wedding</option>
                  <option>Anniversary</option>
                  <option>Baby Shower</option>
                  <option>Corporate Event</option>
                  <option>Other</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Event Date</label>
                <div class="input-group-custom">
                  <i class="bi bi-calendar3"></i>
                  <input type="date" class="form-control-custom">
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label">City</label>
                <div class="input-group-custom">
                  <i class="bi bi-geo-alt"></i>
                  <input type="text" class="form-control-custom" placeholder="Your city">
                </div>
              </div>
              <div class="col-12">
                <label class="form-label">Message *</label>
                <textarea class="form-control-custom" rows="4" placeholder="Tell us about your event and decoration requirements..." required style="border:2px solid var(--border);border-radius:var(--radius-sm);padding:0.7rem 1rem;width:100%;font-size:0.95rem;outline:none;background:#faf8ff;resize:vertical;font-family:inherit"></textarea>
              </div>
              <div class="col-12">
                <button type="submit" class="btn-primary-custom" style="font-size:1rem;padding:0.85rem 2.5rem">
                  <i class="bi bi-send-fill"></i> Send Message
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- FAQ -->
    <div style="margin-top:4rem">
      <div class="text-center mb-4">
        <span class="section-badge">❓ FAQ</span>
        <h2 class="section-title">Frequently Asked Questions</h2>
      </div>
      <div class="row g-3">
        <div class="col-md-6">
          <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--shadow);padding:1.2rem">
            <h6 style="font-weight:800;color:var(--primary);margin-bottom:0.5rem">How far in advance should I book?</h6>
            <p style="color:var(--text-muted);font-size:0.88rem;margin:0">We recommend booking at least 3-5 days in advance for regular events and 2-4 weeks for weddings to ensure availability.</p>
          </div>
        </div>
        <div class="col-md-6">
          <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--shadow);padding:1.2rem">
            <h6 style="font-weight:800;color:var(--primary);margin-bottom:0.5rem">What is your cancellation policy?</h6>
            <p style="color:var(--text-muted);font-size:0.88rem;margin:0">Free cancellation up to 24 hours before the event. 50% refund for cancellations within 24 hours. No refund on day of event.</p>
          </div>
        </div>
        <div class="col-md-6">
          <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--shadow);padding:1.2rem">
            <h6 style="font-weight:800;color:var(--primary);margin-bottom:0.5rem">Do you offer custom decoration packages?</h6>
            <p style="color:var(--text-muted);font-size:0.88rem;margin:0">Absolutely! Contact us with your requirements and we'll create a personalized package within your budget.</p>
          </div>
        </div>
        <div class="col-md-6">
          <div style="background:#fff;border-radius:var(--radius);box-shadow:var(--shadow);padding:1.2rem">
            <h6 style="font-weight:800;color:var(--primary);margin-bottom:0.5rem">How long does setup take?</h6>
            <p style="color:var(--text-muted);font-size:0.88rem;margin:0">Most setups take 2-3 hours. For larger events like weddings, our team arrives 4-6 hours before to ensure everything is perfect.</p>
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
    <div class="nav-item" onclick="location.href='cart.html'" style="position:relative">
      <i class="bi bi-bag-fill"></i><span>Cart</span>
      <span class="badge-cart cart-count" style="display:none;position:absolute;top:2px;left:50%">0</span>
    </div>
    <div class="nav-item active" onclick="window.open('tel:+919876543210')"><i class="bi bi-telephone-fill"></i><span>Call Us</span></div>
    <div class="nav-item" onclick="window.open('https://wa.me/919876543210')"><i class="bi bi-whatsapp"></i><span>WhatsApp</span></div>
    <div class="nav-item" onclick="location.href='login.html'"><i class="bi bi-person-fill"></i><span>Login</span></div>
  </div>
</div>

<button class="scroll-top-btn" id="scrollTopBtn"><i class="bi bi-chevron-up"></i></button>
<div id="toastContainer" class="toast-container-custom"></div>
@endsection
