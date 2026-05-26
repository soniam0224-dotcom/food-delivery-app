/**
 * Admin UI — uses APP_DATA + localStorage until PHP backend is ready.
 */
document.addEventListener('DOMContentLoaded', () => {
  const logout = document.getElementById('adminLogout');
  if (logout) {
    logout.addEventListener('click', (e) => {
      e.preventDefault();
      setAdminLoggedIn(false);
      window.location.href = (window.APP_BASE || '') + 'admin/login.php';
    });
  }

  const toggle = document.querySelector('.admin-toggle');
  const sidebar = document.getElementById('adminSidebar');
  if (toggle && sidebar) {
    toggle.addEventListener('click', () => sidebar.classList.toggle('open'));
  }

  if (document.body.dataset.adminPage === 'dashboard') {
    renderDashboard();
  }
  if (document.body.dataset.adminPage === 'foods') {
    renderFoodsTable();
  }
  if (document.body.dataset.adminPage === 'categories') {
    renderCategoriesTable();
  }
  if (document.body.dataset.adminPage === 'orders') {
    renderAdminOrders();
  }
  if (document.body.dataset.adminPage === 'users') {
    renderUsersTable();
  }
  if (document.body.dataset.adminPage === 'restaurants') {
    renderRestaurantsTable();
  }
});

function renderDashboard() {
  const orders = getAllOrdersForAdmin();
  const pending = orders.filter((o) => o.status === 'pending').length;
  setText('statUsers', '3');
  setText('statRestaurants', String(APP_DATA.restaurants.length));
  setText('statFoods', String(APP_DATA.foods.length));
  setText('statOrders', String(orders.length));
  setText('statPending', String(pending));

  const tbody = document.getElementById('recentOrdersBody');
  if (!tbody) return;
  const recent = orders.slice(0, 5);
  if (!recent.length) {
    tbody.innerHTML = '<tr><td colspan="5">No orders yet</td></tr>';
    return;
  }
  tbody.innerHTML = recent
    .map(
      (o) => `
    <tr>
      <td>#${o.id}</td>
      <td>${o.customer_name}</td>
      <td>${o.restaurant_name}</td>
      <td>${formatPrice(o.total)}</td>
      <td><span class="badge badge-warning">${o.status}</span></td>
    </tr>`
    )
    .join('');
}

function getAllOrdersForAdmin() {
  const local = getOrders();
  const demo = [
    {
      id: 1001,
      customer_name: 'John Doe',
      restaurant_name: 'Pizza Palace',
      total: 598,
      status: 'delivered',
      created_at: '2025-05-20',
    },
  ];
  return [
    ...local.map((o) => ({
      id: o.id,
      customer_name: o.customer_name || 'Customer',
      restaurant_name: o.restaurant_name,
      total: o.total,
      status: o.status,
      created_at: o.created_at,
    })),
    ...demo,
  ];
}

function setText(id, val) {
  const el = document.getElementById(id);
  if (el) el.textContent = val;
}

function renderFoodsTable() {
  const tbody = document.getElementById('foodsTableBody');
  if (!tbody) return;
  tbody.innerHTML = APP_DATA.foods
    .map((f) => {
      const r = getRestaurant(f.restaurant_id);
      const c = getCategory(f.category_id);
      return `<tr>
        <td><img class="table-img" src="${f.image}" alt=""></td>
        <td>${f.name}</td>
        <td>${r ? r.name : '-'}</td>
        <td>${c ? c.name : '-'}</td>
        <td>${formatPrice(f.price)}</td>
        <td>${f.is_veg ? '<span class="badge badge-success">Veg</span>' : '<span class="badge badge-danger">Non-Veg</span>'}</td>
        <td class="action-btns">
          <button class="btn-admin btn-admin-outline btn-admin-sm" onclick="alert('Connect PHP backend to edit')">Edit</button>
          <button class="btn-admin btn-admin-outline btn-admin-sm" onclick="alert('Connect PHP backend to delete')">Delete</button>
        </td>
      </tr>`;
    })
    .join('');
}

function renderCategoriesTable() {
  const tbody = document.getElementById('categoriesTableBody');
  if (!tbody) return;
  tbody.innerHTML = APP_DATA.categories
    .map(
      (c) => `<tr>
      <td>${c.icon}</td>
      <td>${c.name}</td>
      <td class="action-btns">
        <button class="btn-admin btn-admin-outline btn-admin-sm" onclick="alert('Connect PHP backend')">Edit</button>
      </td>
    </tr>`
    )
    .join('');
}

function renderRestaurantsTable() {
  const tbody = document.getElementById('restaurantsTableBody');
  if (!tbody) return;
  tbody.innerHTML = APP_DATA.restaurants
    .map(
      (r) => `<tr>
      <td><img class="table-img" src="${r.image}" alt=""></td>
      <td>${r.name}</td>
      <td>★ ${r.rating}</td>
      <td>${r.delivery_time}</td>
      <td><span class="badge badge-success">Active</span></td>
      <td class="action-btns">
        <button class="btn-admin btn-admin-outline btn-admin-sm" onclick="alert('Connect PHP backend')">Edit</button>
      </td>
    </tr>`
    )
    .join('');
}

function renderAdminOrders() {
  const tbody = document.getElementById('ordersTableBody');
  if (!tbody) return;
  const orders = getAllOrdersForAdmin();
  tbody.innerHTML = orders
    .map(
      (o) => `<tr>
      <td>#${o.id}</td>
      <td>${o.customer_name}</td>
      <td>${o.restaurant_name}</td>
      <td>${formatPrice(o.total)}</td>
      <td><span class="badge badge-warning">${o.status}</span></td>
      <td>${formatDate(o.created_at)}</td>
      <td>
        <select class="status-select" data-id="${o.id}" onchange="alert('Connect PHP to update status')">
          <option ${o.status === 'pending' ? 'selected' : ''}>pending</option>
          <option ${o.status === 'confirmed' ? 'selected' : ''}>confirmed</option>
          <option ${o.status === 'delivered' ? 'selected' : ''}>delivered</option>
        </select>
      </td>
    </tr>`
    )
    .join('');
}

function renderUsersTable() {
  const users = [
    { id: 1, name: 'Admin User', email: 'admin@foodapp.com', role: 'admin', phone: '9876543210' },
    { id: 2, name: 'John Doe', email: 'john@example.com', role: 'customer', phone: '9123456780' },
    { id: 3, name: 'Jane Smith', email: 'jane@example.com', role: 'customer', phone: '9988776655' },
  ];
  const tbody = document.getElementById('usersTableBody');
  if (!tbody) return;
  tbody.innerHTML = users
    .map(
      (u) => `<tr>
      <td>${u.name}</td>
      <td>${u.email}</td>
      <td>${u.phone}</td>
      <td><span class="badge ${u.role === 'admin' ? 'badge-danger' : 'badge-success'}">${u.role}</span></td>
    </tr>`
    )
    .join('');
}

function formatDate(d) {
  if (!d) return '-';
  const date = new Date(d);
  return date.toLocaleDateString('en-IN', { day: 'numeric', month: 'short', year: 'numeric' });
}
