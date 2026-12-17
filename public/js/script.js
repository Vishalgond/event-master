/* ===================================================================
   SCRIPT.JS - Cart, Login, UI functionality
   =================================================================== */

const DECORATIONS = [
  { id: 1, title: "Royal Birthday Balloon Setup", category: "Birthday", price: 2499, rating: 4.8, reviews: 124, city: "Mumbai", image: "/images/A.jpg", badge: "Bestseller" },
  { id: 2, title: "Floral Anniversary Decoration", category: "Anniversary", price: 3999, rating: 4.9, reviews: 89, city: "Delhi", image: "https://images.unsplash.com/photo-1519741497674-611481863552?w=400&h=300&fit=crop", badge: "Premium" },
  { id: 3, title: "Baby Shower Pastel Theme", category: "Baby Shower", price: 1899, rating: 4.7, reviews: 67, city: "Bangalore", image: "https://images.unsplash.com/photo-1508766917616-d22f3f1eea14?w=400&h=300&fit=crop", badge: "New" },
  { id: 4, title: "Grand Wedding Stage Decor", category: "Wedding", price: 15999, rating: 5.0, reviews: 203, city: "Mumbai", image: "https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=400&h=300&fit=crop", badge: "Trending" },
  { id: 5, title: "Kids Party Jungle Theme", category: "Birthday", price: 1599, rating: 4.6, reviews: 54, city: "Hyderabad", image: "https://images.unsplash.com/photo-1464349153735-7db50ed83c84?w=400&h=300&fit=crop", badge: "" },
  { id: 6, title: "Romantic Candle Light Setup", category: "Anniversary", price: 2999, rating: 4.8, reviews: 91, city: "Pune", image: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=300&fit=crop", badge: "Popular" },
  { id: 7, title: "Corporate Event Decor", category: "Corporate", price: 8999, rating: 4.5, reviews: 38, city: "Delhi", image: "https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=400&h=300&fit=crop", badge: "" },
  { id: 8, title: "Fairy Lights Surprise Room", category: "Surprise", price: 1299, rating: 4.7, reviews: 145, city: "Bangalore", image: "https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=400&h=300&fit=crop", badge: "Budget" },
];

const CATEGORIES = [
  { name: "Birthday", icon: "🎂", image: "https://images.unsplash.com/photo-1530103862676-de8c9debad1d?w=200&h=200&fit=crop" },
  { name: "Wedding", icon: "💍", image: "https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=200&h=200&fit=crop" },
  { name: "Anniversary", icon: "💕", image: "https://images.unsplash.com/photo-1519741497674-611481863552?w=200&h=200&fit=crop" },
  { name: "Baby Shower", icon: "🍼", image: "https://images.unsplash.com/photo-1508766917616-d22f3f1eea14?w=200&h=200&fit=crop" },
  { name: "Surprise", icon: "🎉", image: "https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=200&h=200&fit=crop" },
  { name: "Corporate", icon: "🏢", image: "https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=200&h=200&fit=crop" },
  { name: "Festival", icon: "🪔", image: "https://images.unsplash.com/photo-1564121211835-e88c852648ab?w=200&h=200&fit=crop" },
  { name: "Kids Party", icon: "🎈", image: "https://images.unsplash.com/photo-1464349153735-7db50ed83c84?w=200&h=200&fit=crop" },
];

// ===== CART STATE =====
let cart = JSON.parse(localStorage.getItem('evdeco_cart') || '[]');

function saveCart() {
  localStorage.setItem('evdeco_cart', JSON.stringify(cart));
  updateCartBadge();
}

function updateCartBadge() {
  const count = cart.reduce((s, i) => s + i.qty, 0);
  document.querySelectorAll('.cart-count').forEach(el => {
    el.textContent = count;
    el.style.display = count > 0 ? 'flex' : 'none';
  });
}

function addToCart(id) {
  const item = DECORATIONS.find(d => d.id === id);
  if (!item) return;
  const existing = cart.find(c => c.id === id);
  if (existing) {
    existing.qty++;
  } else {
    cart.push({ ...item, qty: 1 });
  }
  saveCart();
  showToast(`"${item.title}" added to cart!`, 'success');
}

function removeFromCart(id) {
  cart = cart.filter(c => c.id !== id);
  saveCart();
  renderCartPage();
}

function updateQty(id, delta) {
  const item = cart.find(c => c.id === id);
  if (!item) return;
  item.qty = Math.max(1, item.qty + delta);
  saveCart();
  renderCartPage();
}

// ===== AUTH STATE =====
let user = JSON.parse(localStorage.getItem('evdeco_user') || 'null');

function login(name, email) {
  user = { name, email, orders: 3, saved: 7 };
  localStorage.setItem('evdeco_user', JSON.stringify(user));
  updateAuthUI();
  showToast(`Welcome back, ${name}!`, 'success');
}

function logout() {
  user = null;
  localStorage.removeItem('evdeco_user');
  updateAuthUI();
  showToast('Logged out successfully', 'success');
  if (window.location.pathname.includes('profile')) {
    setTimeout(() => window.location.href = 'login.html', 800);
  }
}

function updateAuthUI() {
  const loginBtns = document.querySelectorAll('.auth-login-btn');
  const logoutBtns = document.querySelectorAll('.auth-logout-btn');
  const userMenus = document.querySelectorAll('.auth-user-menu');
  const userNames = document.querySelectorAll('.auth-user-name');

  if (user) {
    loginBtns.forEach(b => b.style.display = 'none');
    logoutBtns.forEach(b => b.style.display = 'inline-flex');
    userMenus.forEach(m => m.style.display = 'flex');
    userNames.forEach(n => n.textContent = user.name.split(' ')[0]);
  } else {
    loginBtns.forEach(b => b.style.display = 'inline-flex');
    logoutBtns.forEach(b => b.style.display = 'none');
    userMenus.forEach(m => m.style.display = 'none');
  }
}

// ===== TOAST =====
function showToast(msg, type = 'info') {
  let container = document.getElementById('toastContainer');
  if (!container) {
    container = document.createElement('div');
    container.id = 'toastContainer';
    container.className = 'toast-container-custom';
    document.body.appendChild(container);
  }
  const icons = { success: 'bi-check-circle-fill', error: 'bi-x-circle-fill', info: 'bi-info-circle-fill' };
  const toast = document.createElement('div');
  toast.className = `toast-custom ${type} fade-in`;
  toast.innerHTML = `<i class="bi ${icons[type] || icons.info}"></i><span>${msg}</span>`;
  container.appendChild(toast);
  setTimeout(() => toast.remove(), 3000);
}

// ===== MOBILE DRAWER =====
function openDrawer() {
  document.getElementById('mobileDrawer')?.classList.add('open');
  document.getElementById('drawerOverlay')?.classList.add('show');
  document.body.style.overflow = 'hidden';
}
function closeDrawer() {
  document.getElementById('mobileDrawer')?.classList.remove('open');
  document.getElementById('drawerOverlay')?.classList.remove('show');
  document.body.style.overflow = '';
}

// ===== RENDER DECORATION CARDS =====
function renderDecoCards(items, containerId) {
  const container = document.getElementById(containerId);
  if (!container) return;
  container.innerHTML = items.map(item => `
    <div class="col-6 col-md-4 col-lg-3 mb-4 fade-in ">
      <div class="deco-card h-100 mx-2">
        <div class="deco-card-img" >
          <img src="${item.image}" alt="${item.title}" loading="lazy">
          ${item.badge ? `<span class="deco-card-badge">${item.badge}</span>` : ''}
          <button class="deco-card-fav" onclick="toggleFav(this)"><i class="bi bi-heart"></i></button>
        </div>
        <div class="deco-card-body">
          <div class="deco-card-title">${item.title}</div>
          <div class="deco-card-loc"><i class="bi bi-geo-alt" style="color:var(--pink)"></i> ${item.city}</div>
          <div class="deco-rating">
            <i class="bi bi-star-fill"></i> ${item.rating}
            <span>(${item.reviews} reviews)</span>
          </div>
          <div class="d-flex align-items-center justify-content-between mt-auto pt-2">
            <div class="deco-price">₹${item.price.toLocaleString()} <small>/setup</small></div>
            <button class="btn-add-cart" onclick="handleAddCart(${item.id}, this)">
              <i class="bi bi-cart-plus"></i>
            </button>
          </div>
        </div>
      </div>
    </div>
  `).join('');
}

function handleAddCart(id, btn) {
  addToCart(id);
  btn.classList.add('added');
  btn.innerHTML = '<i class="bi bi-check-lg"></i> Added';
  setTimeout(() => {
    btn.classList.remove('added');
    btn.innerHTML = '<i class="bi bi-cart-plus"></i>';
  }, 2000);
}

function toggleFav(btn) {
  btn.classList.toggle('active');
  const icon = btn.querySelector('i');
  if (btn.classList.contains('active')) {
    icon.className = 'bi bi-heart-fill';
    showToast('Saved to wishlist!', 'success');
  } else {
    icon.className = 'bi bi-heart';
  }
}

// ===== RENDER CATEGORIES =====
function renderCategories(containerId, clickable = false) {
  const container = document.getElementById(containerId);
  if (!container) return;
  container.innerHTML = CATEGORIES.map((cat, i) => `
    <div class="cat-item ${i === 0 ? 'active' : ''}" onclick="filterByCategory('${cat.name}', this)">
      <div class="cat-circle">
        <img src="${cat.image}" alt="${cat.name}">
      </div>
      <span>${cat.name}</span>
    </div>
  `).join('');
}

function filterByCategory(name, el) {
  document.querySelectorAll('.cat-item').forEach(c => c.classList.remove('active'));
  el.classList.add('active');
  const filtered = name === 'All' ? DECORATIONS : DECORATIONS.filter(d => d.category === name);
  renderDecoCards(filtered, 'decoGrid');
  if (!document.getElementById('decoGrid')) {
    // navigate to decorations page
    window.location.href = `decorations.html?cat=${encodeURIComponent(name)}`;
  }
}

// ===== CART PAGE =====
function renderCartPage() {
  const container = document.getElementById('cartItems');
  const emptyEl = document.getElementById('cartEmpty');
  const summaryEl = document.getElementById('cartSummary');
  if (!container) return;

  if (cart.length === 0) {
    container.innerHTML = '';
    if (emptyEl) emptyEl.style.display = 'block';
    if (summaryEl) summaryEl.style.display = 'none';
    return;
  }
  if (emptyEl) emptyEl.style.display = 'none';
  if (summaryEl) summaryEl.style.display = 'block';

  container.innerHTML = cart.map(item => `
    <div class="cart-item-card fade-in">
      <img src="${item.image}" alt="${item.title}" class="cart-item-img">
      <div class="flex-grow-1">
        <div class="cart-item-title">${item.title}</div>
        <div style="font-size:0.8rem;color:var(--text-muted)"><i class="bi bi-geo-alt"></i> ${item.city}</div>
        <div class="cart-item-price mt-1">₹${item.price.toLocaleString()}</div>
      </div>
      <div class="d-flex flex-column align-items-end gap-2">
        <div class="qty-control">
          <button class="qty-btn" onclick="updateQty(${item.id}, -1)">-</button>
          <span class="qty-val">${item.qty}</span>
          <button class="qty-btn" onclick="updateQty(${item.id}, 1)">+</button>
        </div>
        <button class="remove-btn" onclick="removeFromCart(${item.id})"><i class="bi bi-trash"></i> Remove</button>
      </div>
    </div>
  `).join('');

  const subtotal = cart.reduce((s, i) => s + i.price * i.qty, 0);
  const tax = Math.round(subtotal * 0.05);
  const total = subtotal + tax;
  
  document.getElementById('cartSubtotal').textContent = `₹${subtotal.toLocaleString()}`;
  document.getElementById('cartTax').textContent = `₹${tax.toLocaleString()}`;
  document.getElementById('cartTotal').textContent = `₹${total.toLocaleString()}`;
  document.getElementById('cartItemCount').textContent = cart.reduce((s,i) => s+i.qty, 0);
}

// ===== PROFILE PAGE =====
function renderProfilePage() {
  if (!document.getElementById('profileSection')) return;
  if (!user) {
    window.location.href = 'login.html';
    return;
  }
  document.getElementById('profileName').textContent = user.name;
  document.getElementById('profileEmail').textContent = user.email;
  document.getElementById('profileOrders').textContent = user.orders || 3;
  document.getElementById('profileSaved').textContent = user.saved || 7;
  document.getElementById('profileAvatar').src = `https://api.dicebear.com/7.x/initials/svg?seed=${encodeURIComponent(user.name)}&backgroundColor=7c3aed&textColor=ffffff`;
}

// ===== SCROLL TO TOP =====
function initScrollTop() {
  const btn = document.getElementById('scrollTopBtn');
  if (!btn) return;
  window.addEventListener('scroll', () => {
    btn.classList.toggle('visible', window.scrollY > 400);
  });
  btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
}

// ===== ACTIVE NAV LINKS =====
function setActiveNav() {
  const path = window.location.pathname.split('/').pop() || 'index.html';
  document.querySelectorAll('.nav-link[data-page], .drawer-nav a[data-page], .bottom-nav .nav-item[data-page]').forEach(link => {
    const page = link.getAttribute('data-page');
    if (path === page || (path === '' && page === 'index.html')) {
      link.classList.add('active');
    }
  });
}

// ===== INIT =====
document.addEventListener('DOMContentLoaded', () => {
  updateCartBadge();
  updateAuthUI();
  initScrollTop();
  setActiveNav();

  // Hamburger
  document.getElementById('hamburgerBtn')?.addEventListener('click', openDrawer);
  document.getElementById('drawerOverlay')?.addEventListener('click', closeDrawer);
  document.getElementById('drawerClose')?.addEventListener('click', closeDrawer);

  // Mobile cart button
  document.getElementById('mobileCartBtn')?.addEventListener('click', () => {
    window.location.href = 'cart.html';
  });

  // Category scroll render
  renderCategories('categoryScroll');

  // Home page decorations
  if (document.getElementById('decoGrid')) {
    renderDecoCards(DECORATIONS, 'decoGrid');
  }

  // Cart page
  renderCartPage();

  // Profile page
  renderProfilePage();

  // Checkout button
  document.getElementById('checkoutBtn')?.addEventListener('click', () => {
    if (cart.length === 0) return;
    showToast('🎉 Order placed successfully! We\'ll contact you soon.', 'success');
    cart = [];
    saveCart();
    setTimeout(() => renderCartPage(), 500);
  });

  // Login form
  document.getElementById('loginForm')?.addEventListener('submit', (e) => {
    e.preventDefault();
    const email = document.getElementById('loginEmail').value;
    const name = email.split('@')[0].replace(/[^a-zA-Z\s]/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
    login(name, email);
    showToast('Login successful! Redirecting...', 'success');
    setTimeout(() => window.location.href = 'profile.html', 1000);
  });

  // Signup form
  document.getElementById('signupForm')?.addEventListener('submit', (e) => {
    e.preventDefault();
    const name = document.getElementById('signupName').value;
    const email = document.getElementById('signupEmail').value;
    login(name, email);
    showToast('Account created! Welcome aboard!', 'success');
    setTimeout(() => window.location.href = 'profile.html', 1000);
  });

  // Logout buttons
  document.querySelectorAll('.logout-trigger').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      logout();
    });
  });

  // Profile logout
  document.getElementById('profileLogoutBtn')?.addEventListener('click', logout);

  // Contact form
  document.getElementById('contactForm')?.addEventListener('submit', (e) => {
    e.preventDefault();
    showToast('Message sent! We\'ll get back to you within 24 hours.', 'success');
    e.target.reset();
  });

  // Filter buttons on decorations page
  document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      const filter = this.getAttribute('data-filter');
      const filtered = filter === 'all' ? DECORATIONS : DECORATIONS.filter(d => d.category === filter);
      renderDecoCards(filtered, 'decoGrid');
    });
  });

  // URL param category filter
  const urlCat = new URLSearchParams(window.location.search).get('cat');
  if (urlCat && document.getElementById('decoGrid')) {
    const filtered = DECORATIONS.filter(d => d.category === urlCat);
    renderDecoCards(filtered.length ? filtered : DECORATIONS, 'decoGrid');
    document.querySelectorAll('.filter-btn').forEach(b => {
      b.classList.toggle('active', b.getAttribute('data-filter') === urlCat || (b.getAttribute('data-filter') === 'all' && !filtered.length));
    });
  }

  // Detail page
  if (document.getElementById('detailSection')) {
    const id = parseInt(new URLSearchParams(window.location.search).get('id')) || 1;
    const item = DECORATIONS.find(d => d.id === id) || DECORATIONS[0];
    document.getElementById('detailTitle').textContent = item.title;
    document.getElementById('detailPrice').textContent = `₹${item.price.toLocaleString()}`;
    document.getElementById('detailRating').textContent = item.rating;
    document.getElementById('detailReviews').textContent = item.reviews;
    document.getElementById('detailCity').textContent = item.city;
    document.getElementById('detailCategory').textContent = item.category;
    document.getElementById('detailMainImg').src = item.image;
    document.getElementById('detailAddCart').addEventListener('click', () => {
      addToCart(item.id);
    });
  }
});
