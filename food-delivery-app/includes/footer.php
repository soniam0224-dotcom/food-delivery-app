<?php if (!isset($base)) { $base = ''; } ?>
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <h4>🍽️ Foodie</h4>
                <p style="font-size:0.9rem;opacity:0.8">Order food from the best restaurants near you. Fast delivery, great taste.</p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="<?php echo $base; ?>index.php">Home</a></li>
                    <li><a href="<?php echo $base; ?>pages/restaurants.php">Restaurants</a></li>
                    <li><a href="<?php echo $base; ?>pages/cart.php">Cart</a></li>
                </ul>
            </div>
            <div>
                <h4>Account</h4>
                <ul>
                    <li><a href="<?php echo $base; ?>pages/login.php">Login</a></li>
                    <li><a href="<?php echo $base; ?>pages/register.php">Register</a></li>
                    <li><a href="<?php echo $base; ?>pages/orders.php">My Orders</a></li>
                </ul>
            </div>
            <div>
                <h4>Admin</h4>
                <ul>
                    <li><a href="<?php echo $base; ?>admin/login.php">Admin Login</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; <?php echo date('Y'); ?> Foodie — Student Project. Frontend demo; connect your PHP backend.
        </div>
    </div>
</footer>
