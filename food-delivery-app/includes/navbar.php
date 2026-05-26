<?php
if (!isset($base)) {
    $base = '';
}
if (!isset($currentPage)) {
    $currentPage = '';
}
?>
<header class="navbar">
    <div class="container navbar-inner">
        <a href="<?php echo $base; ?>index.php" class="logo">🍽️ Food<span>ie</span></a>

        <ul class="nav-links">
            <li><a href="<?php echo $base; ?>index.php" class="<?php echo $currentPage === 'home' ? 'active' : ''; ?>">Home</a></li>
            <li><a href="<?php echo $base; ?>pages/restaurants.php" class="<?php echo $currentPage === 'restaurants' ? 'active' : ''; ?>">Restaurants</a></li>
            <li class="nav-user" style="display:none"><a href="<?php echo $base; ?>pages/orders.php" class="<?php echo $currentPage === 'orders' ? 'active' : ''; ?>">Orders</a></li>
            <li class="nav-user" style="display:none"><a href="<?php echo $base; ?>pages/profile.php" class="<?php echo $currentPage === 'profile' ? 'active' : ''; ?>">Profile</a></li>
            <li class="nav-guest"><a href="<?php echo $base; ?>pages/login.php" class="<?php echo $currentPage === 'login' ? 'active' : ''; ?>">Login</a></li>
            <li class="nav-guest"><a href="<?php echo $base; ?>pages/register.php" class="<?php echo $currentPage === 'register' ? 'active' : ''; ?>">Register</a></li>
            <li class="nav-user" style="display:none"><a href="#" class="nav-logout">Logout (<span class="nav-user-name"></span>)</a></li>
        </ul>

        <div class="nav-actions">
            <a href="<?php echo $base; ?>pages/cart.php" class="cart-btn" aria-label="Cart">
                🛒
                <span class="cart-count" style="display:none">0</span>
            </a>
            <button type="button" class="menu-toggle" aria-label="Menu">☰</button>
        </div>
    </div>
</header>
