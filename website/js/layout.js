function renderHeader(active) {
  const el = document.getElementById('site-header');
  if (!el) return;
  el.innerHTML = `
    <header class="navbar">
      <div class="container navbar-inner">
        <a href="index.html" class="logo">🍽️ Food<span>ie</span></a>
        <ul class="nav-links">
          <li><a href="index.html" class="${active === 'home' ? 'active' : ''}">Home</a></li>
          <li><a href="restaurants.html" class="${active === 'restaurants' ? 'active' : ''}">Restaurants</a></li>
          <li class="nav-user" style="display:none"><a href="orders.html" class="${active === 'orders' ? 'active' : ''}">Orders</a></li>
          <li class="nav-user" style="display:none"><a href="profile.html" class="${active === 'profile' ? 'active' : ''}">Profile</a></li>
          <li class="nav-guest"><a href="login.html">Login</a></li>
          <li class="nav-guest"><a href="register.html">Register</a></li>
          <li class="nav-user" style="display:none"><a href="#" class="nav-logout">Logout (<span class="nav-user-name"></span>)</a></li>
        </ul>
        <div class="nav-actions">
          <a href="cart.html" class="cart-btn" aria-label="Cart">🛒<span class="cart-count" style="display:none">0</span></a>
          <button type="button" class="menu-toggle" aria-label="Menu">☰</button>
        </div>
      </div>
    </header>`;
}

function renderFooter() {
  const el = document.getElementById('site-footer');
  if (!el) return;
  el.innerHTML = `
    <footer class="footer">
      <div class="container">
        <div class="footer-grid">
          <div>
            <h4>🍽️ Foodie</h4>
            <p style="font-size:0.9rem;opacity:0.8">Order food from the best restaurants near you.</p>
          </div>
          <div>
            <h4>Links</h4>
            <ul>
              <li><a href="index.html">Home</a></li>
              <li><a href="restaurants.html">Restaurants</a></li>
              <li><a href="cart.html">Cart</a></li>
            </ul>
          </div>
          <div>
            <h4>Account</h4>
            <ul>
              <li><a href="login.html">Login</a></li>
              <li><a href="register.html">Register</a></li>
              <li><a href="orders.html">My Orders</a></li>
            </ul>
          </div>
        </div>
        <div class="footer-bottom">&copy; ${new Date().getFullYear()} Foodie — Food Delivery Website</div>
      </div>
    </footer>`;
}

function initPage(active) {
  renderHeader(active);
  renderFooter();
  initMobileNav();
  initNavbarAuth();
  updateCartBadge();
}
