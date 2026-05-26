const USER_KEY = 'foodie_user';
const ORDERS_KEY = 'foodie_orders';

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

function requireLogin(page) {
  if (!isLoggedIn()) {
    window.location.href = 'login.html?redirect=' + encodeURIComponent(page || 'index.html');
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
  document.querySelectorAll('.nav-guest').forEach((el) => (el.style.display = user ? 'none' : ''));
  document.querySelectorAll('.nav-user').forEach((el) => (el.style.display = user ? '' : 'none'));
  const nameEl = document.querySelector('.nav-user-name');
  if (nameEl && user) nameEl.textContent = user.name.split(' ')[0];

  const logoutBtn = document.querySelector('.nav-logout');
  if (logoutBtn) {
    logoutBtn.addEventListener('click', (e) => {
      e.preventDefault();
      logoutUser();
      showToast('Logged out');
      setTimeout(() => (window.location.href = 'index.html'), 500);
    });
  }
}

function renderRestaurantCard(r) {
  return `
    <a href="menu.html?id=${r.id}" class="restaurant-card">
      <div class="restaurant-img" style="background-image:url('${r.image}')">
        <span class="badge">${r.delivery_time}</span>
      </div>
      <div class="restaurant-body">
        <h3>${r.name}</h3>
        <div class="restaurant-meta">
          <span class="rating">★ ${r.rating}</span>
          <span>${r.address}</span>
        </div>
        <p>${r.description}</p>
      </div>
    </a>`;
}

function renderFoodCard(food) {
  const qty = getCartItemQty(food.id);
  const vegClass = food.is_veg ? 'veg-badge' : 'veg-badge non-veg-badge';
  const qtyHtml =
    qty > 0
      ? `<div class="qty-control" data-food-id="${food.id}">
          <button type="button" class="qty-minus">−</button>
          <span>${qty}</span>
          <button type="button" class="qty-plus">+</button>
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
    </article>`;
}

function bindFoodCardActions(container) {
  if (!container) return;
  container.addEventListener('click', (e) => {
    const addBtn = e.target.closest('.add-btn');
    const plus = e.target.closest('.qty-plus');
    const minus = e.target.closest('.qty-minus');
    if (addBtn && addToCart(addBtn.dataset.foodId)) refreshFoodCards(container);
    if (plus) {
      updateCartQty(plus.closest('.qty-control').dataset.foodId, 1);
      refreshFoodCards(container);
    }
    if (minus) {
      updateCartQty(minus.closest('.qty-control').dataset.foodId, -1);
      refreshFoodCards(container);
    }
  });
}

function refreshFoodCards(container) {
  container.querySelectorAll('.food-card').forEach((card) => {
    const id = card.dataset.foodId;
    const food = getFood(id);
    const footer = card.querySelector('.food-card-footer');
    if (!food || !footer) return;
    const qty = getCartItemQty(id);
    footer.innerHTML =
      `<span class="price">${formatPrice(food.price)}</span>` +
      (qty > 0
        ? `<div class="qty-control" data-food-id="${id}">
            <button type="button" class="qty-minus">−</button><span>${qty}</span>
            <button type="button" class="qty-plus">+</button></div>`
        : `<button type="button" class="btn btn-primary btn-sm add-btn" data-food-id="${id}">ADD</button>`);
  });
  updateCartBadge();
}

document.addEventListener('DOMContentLoaded', () => {
  initMobileNav();
  initNavbarAuth();
});
