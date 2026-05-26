/**
 * App helpers — auth & orders in localStorage (swap for PHP sessions later).
 */
const USER_KEY = 'foodie_user';
const ORDERS_KEY = 'foodie_orders';
const ADMIN_KEY = 'foodie_admin';

function getCurrentUser() {
  try {
    return JSON.parse(localStorage.getItem(USER_KEY));
  } catch {
    return null;
  }
}

function setCurrentUser(user) {
  localStorage.setItem(USER_KEY, JSON.stringify(user));
}

function logoutUser() {
  localStorage.removeItem(USER_KEY);
}

function isLoggedIn() {
  return !!getCurrentUser();
}

function requireLogin(redirectUrl) {
  if (!isLoggedIn()) {
    const next = encodeURIComponent(redirectUrl || window.location.pathname);
    window.location.href =
      (window.APP_BASE || '') + 'pages/login.php?redirect=' + next;
    return false;
  }
  return true;
}

function getOrders() {
  try {
    return JSON.parse(localStorage.getItem(ORDERS_KEY)) || [];
  } catch {
    return [];
  }
}

function saveOrder(order) {
  const orders = getOrders();
  order.id = Date.now();
  order.created_at = new Date().toISOString();
  orders.unshift(order);
  localStorage.setItem(ORDERS_KEY, JSON.stringify(orders));
  return order;
}

function isAdminLoggedIn() {
  return localStorage.getItem(ADMIN_KEY) === 'true';
}

function setAdminLoggedIn(value) {
  if (value) {
    localStorage.setItem(ADMIN_KEY, 'true');
  } else {
    localStorage.removeItem(ADMIN_KEY);
  }
}

function requireAdmin() {
  if (!isAdminLoggedIn()) {
    window.location.href = (window.APP_BASE || '') + 'admin/login.php';
    return false;
  }
  return true;
}

function showToast(message) {
  let toast = document.querySelector('.toast');
  if (!toast) {
    toast = document.createElement('div');
    toast.className = 'toast';
    document.body.appendChild(toast);
  }
  toast.textContent = message;
  toast.classList.add('show');
  clearTimeout(toast._timer);
  toast._timer = setTimeout(() => toast.classList.remove('show'), 2800);
}

function initMobileNav() {
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('.nav-links');
  if (toggle && nav) {
    toggle.addEventListener('click', () => nav.classList.toggle('open'));
  }
}

function initNavbarAuth() {
  const user = getCurrentUser();
  const guestLinks = document.querySelectorAll('.nav-guest');
  const userLinks = document.querySelectorAll('.nav-user');
  const userNameEl = document.querySelector('.nav-user-name');

  guestLinks.forEach((el) => (el.style.display = user ? 'none' : ''));
  userLinks.forEach((el) => (el.style.display = user ? '' : 'none'));
  if (userNameEl && user) {
    userNameEl.textContent = user.name.split(' ')[0];
  }

  const logoutBtn = document.querySelector('.nav-logout');
  if (logoutBtn) {
    logoutBtn.addEventListener('click', (e) => {
      e.preventDefault();
      logoutUser();
      showToast('Logged out');
      setTimeout(() => {
        window.location.href = (window.APP_BASE || '') + 'index.php';
      }, 600);
    });
  }
}

function renderRestaurantCard(restaurant, base) {
  return `
    <a href="${base}pages/menu.php?id=${restaurant.id}" class="restaurant-card">
      <div class="restaurant-img" style="background-image:url('${restaurant.image}')">
        <span class="badge">${restaurant.delivery_time}</span>
      </div>
      <div class="restaurant-body">
        <h3>${restaurant.name}</h3>
        <div class="restaurant-meta">
          <span class="rating">★ ${restaurant.rating}</span>
          <span>${restaurant.address}</span>
        </div>
        <p>${restaurant.description}</p>
      </div>
    </a>
  `;
}

function renderFoodCard(food, base) {
  const qty = getCartItemQty(food.id);
  const vegClass = food.is_veg ? 'veg-badge' : 'veg-badge non-veg-badge';
  const qtyHtml =
    qty > 0
      ? `<div class="qty-control" data-food-id="${food.id}">
          <button type="button" class="qty-minus" aria-label="Decrease">−</button>
          <span>${qty}</span>
          <button type="button" class="qty-plus" aria-label="Increase">+</button>
        </div>`
      : `<button type="button" class="btn btn-primary btn-sm add-btn" data-food-id="${food.id}">ADD</button>`;

  return `
    <article class="food-card" data-food-id="${food.id}">
      <div class="food-card-img" style="background-image:url('${food.image}')"></div>
      <div class="food-card-info">
        <h4><span class="${vegClass}"></span>${food.name}</h4>
        <p>${food.description}</p>
        <div class="food-card-footer">
          <span class="price">${formatPrice(food.price)}</span>
          ${qtyHtml}
        </div>
      </div>
    </article>
  `;
}

function bindFoodCardActions(container) {
  if (!container) return;

  container.addEventListener('click', (e) => {
    const addBtn = e.target.closest('.add-btn');
    const plus = e.target.closest('.qty-plus');
    const minus = e.target.closest('.qty-minus');

    if (addBtn) {
      const id = addBtn.dataset.foodId;
      if (addToCart(id)) {
        refreshFoodCards(container);
      }
    }
    if (plus) {
      const id = plus.closest('.qty-control').dataset.foodId;
      updateCartQty(id, 1);
      refreshFoodCards(container);
    }
    if (minus) {
      const id = minus.closest('.qty-control').dataset.foodId;
      updateCartQty(id, -1);
      refreshFoodCards(container);
    }
  });
}

function refreshFoodCards(container) {
  container.querySelectorAll('.food-card').forEach((card) => {
    const id = card.dataset.foodId;
    const food = getFood(id);
    const footer = card.querySelector('.food-card-footer');
    if (food && footer) {
      const qty = getCartItemQty(id);
      const priceEl = footer.querySelector('.price');
      const qtyHtml =
        qty > 0
          ? `<div class="qty-control" data-food-id="${id}">
              <button type="button" class="qty-minus">−</button>
              <span>${qty}</span>
              <button type="button" class="qty-plus">+</button>
            </div>`
          : `<button type="button" class="btn btn-primary btn-sm add-btn" data-food-id="${id}">ADD</button>`;
      footer.innerHTML = priceEl.outerHTML + qtyHtml;
    }
  });
  updateCartBadge();
}

document.addEventListener('DOMContentLoaded', () => {
  initMobileNav();
  initNavbarAuth();
});
