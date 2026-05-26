<?php
if (!isset($base)) {
    $base = '../';
}
if (!isset($adminPage)) {
    $adminPage = '';
}
?>
<aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-brand">🍽️ <span>Foodie</span> Admin</div>
    <ul class="admin-nav">
        <li><a href="<?php echo $base; ?>admin/dashboard.php" class="<?php echo $adminPage === 'dashboard' ? 'active' : ''; ?>">📊 Dashboard</a></li>
        <li><a href="<?php echo $base; ?>admin/restaurants.php" class="<?php echo $adminPage === 'restaurants' ? 'active' : ''; ?>">🏪 Restaurants</a></li>
        <li><a href="<?php echo $base; ?>admin/foods.php" class="<?php echo $adminPage === 'foods' ? 'active' : ''; ?>">🍕 Foods</a></li>
        <li><a href="<?php echo $base; ?>admin/categories.php" class="<?php echo $adminPage === 'categories' ? 'active' : ''; ?>">📁 Categories</a></li>
        <li><a href="<?php echo $base; ?>admin/orders.php" class="<?php echo $adminPage === 'orders' ? 'active' : ''; ?>">📦 Orders</a></li>
        <li><a href="<?php echo $base; ?>admin/users.php" class="<?php echo $adminPage === 'users' ? 'active' : ''; ?>">👥 Users</a></li>
    </ul>
    <div class="admin-sidebar-footer">
        <a href="<?php echo $base; ?>index.php">← Back to website</a><br><br>
        <a href="#" id="adminLogout">Logout</a>
    </div>
</aside>
