<!-- ===== FOOTER ===== -->
<footer class="footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4">
        <div class="footer-logo mb-2">🎀 DecoMagic</div>
        <p style="font-size:0.88rem;line-height:1.7;margin-bottom:1rem">Transforming ordinary spaces into extraordinary memories. Your dream event is just a click away.</p>
        <div class="social-icons">
          <a href="#"><i class="bi bi-instagram"></i></a>
          <a href="#"><i class="bi bi-facebook"></i></a>
          <a href="#"><i class="bi bi-twitter-x"></i></a>
          <a href="#"><i class="bi bi-youtube"></i></a>
          <a href="#"><i class="bi bi-whatsapp"></i></a>
        </div>
      </div>
      <div class="col-6 col-md-2">
        <h5>Pages</h5>
        <a href="{{route('index')}}">Home</a>
        <a href="{{route('category')}}">Categories</a>
        <a href="{{route('decoration')}}">Decorations</a>
        <a href="{{route('about')}}">About Us</a>
        <a href="{{ route('contact') }}">Contact</a>
      </div>
      <div class="col-6 col-md-2">
        <h5>Services</h5>
        <a href="#">Birthday Decor</a>
        <a href="#">Wedding Setup</a>
        <a href="#">Anniversary</a>
        <a href="#">Baby Shower</a>
        <a href="#">Corporate Events</a>
      </div>
      <div class="col-md-4">
        <h5>Stay Updated</h5>
        <p style="font-size:0.88rem;margin-bottom:1rem">Get exclusive deals and decoration ideas straight to your inbox.</p>
        <div style="display:flex;gap:0.5rem">
          <input type="email" placeholder="Your email address" style="flex:1;border:1px solid rgba(255,255,255,0.2);background:rgba(255,255,255,0.1);border-radius:50px;padding:0.6rem 1rem;color:#fff;font-size:0.88rem;outline:none">
          <button style="background:var(--gradient);color:#fff;border:none;border-radius:50px;padding:0.6rem 1.2rem;font-weight:700;cursor:pointer;font-size:0.85rem">Subscribe</button>
        </div>
        <p style="font-size:0.82rem;margin-top:1rem;opacity:0.7"><i class="bi bi-telephone"></i> +91 98765 43210 &nbsp; <i class="bi bi-envelope"></i> hello@decomagic.in</p>
      </div>
    </div>
    <div class="footer-bottom">
      <p>© 2026 Techsima. All rights reserved. Made with ❤️ for beautiful celebrations.</p>
    </div>
  </div>
</footer>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>
