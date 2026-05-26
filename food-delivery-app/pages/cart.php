<?php
$base = '../';
$currentPage = '';
$pageTitle = 'Your Cart';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> | Foodie</title>
    <link rel="stylesheet" href="<?php echo $base; ?>assets/css/style.css">
</head>
<body>
<script>window.APP_BASE = '<?php echo $base; ?>';</script>
<?php include $base . 'includes/navbar.php'; ?>

<main>
    <div class="page-header">
        <div class="container">
            <h1>Your cart</h1>
            <p id="cartRestaurantName"></p>
        </div>
    </div>

    <section class="section" style="padding-top:0">
        <div class="container" id="cartContainer"></div>
    </section>
</main>

<?php include $base . 'includes/footer.php'; ?>
<script src="<?php echo $base; ?>assets/js/data.js"></script>
<script src="<?php echo $base; ?>assets/js/cart.js"></script>
<script src="<?php echo $base; ?>assets/js/app.js"></script>
<script>
function renderCartPage() {
    const container = document.getElementById('cartContainer');
    const items = getCartDetails();

    if (!items.length) {
        container.innerHTML = `
            <div class="empty-state">
                <div class="icon">🛒</div>
                <h3>Your cart is empty</h3>
                <p>Add delicious food from a restaurant</p>
                <a href="restaurants.php" class="btn btn-primary">Browse restaurants</a>
            </div>`;
        document.getElementById('cartRestaurantName').textContent = '';
        return;
    }

    const restaurant = items[0].restaurant;
    document.getElementById('cartRestaurantName').textContent =
        restaurant ? 'Ordering from ' + restaurant.name : '';

    const subtotal = getCartSubtotal();
    const delivery = getDeliveryFee();
    const total = getCartTotal();

    const itemsHtml = items.map(item => `
        <div class="cart-item" data-food-id="${item.food_id}">
            <div class="cart-item-img" style="background-image:url('${item.food.image}')"></div>
            <div class="cart-item-info">
                <h4>${item.food.name}</h4>
                <span>${formatPrice(item.food.price)} each</span>
                <div class="qty-control" style="margin-top:0.5rem;display:inline-flex">
                    <button type="button" class="cart-minus">−</button>
                    <span>${item.quantity}</span>
                    <button type="button" class="cart-plus">+</button>
                </div>
            </div>
            <span class="cart-item-price">${formatPrice(item.lineTotal)}</span>
            <button type="button" class="btn btn-ghost btn-sm cart-remove" title="Remove">✕</button>
        </div>
    `).join('');

    container.innerHTML = `
        <div class="cart-layout">
            <div class="cart-items">${itemsHtml}</div>
            <div class="cart-summary">
                <h3>Bill details</h3>
                <div class="summary-row"><span>Item total</span><span>${formatPrice(subtotal)}</span></div>
                <div class="summary-row"><span>Delivery fee</span><span>${delivery === 0 ? 'FREE' : formatPrice(delivery)}</span></div>
                ${subtotal < 500 && subtotal > 0 ? '<p style="font-size:0.8rem;color:var(--gray);margin-bottom:0.5rem">Free delivery on orders above ₹500</p>' : ''}
                <div class="summary-row total"><span>To pay</span><span>${formatPrice(total)}</span></div>
                <a href="checkout.php" class="btn btn-primary btn-block" style="margin-top:1rem">Proceed to checkout</a>
                <button type="button" class="btn btn-ghost btn-block" id="clearCartBtn" style="margin-top:0.5rem">Clear cart</button>
            </div>
        </div>
    `;

    container.querySelectorAll('.cart-plus').forEach(btn => {
        btn.addEventListener('click', () => {
            updateCartQty(btn.closest('.cart-item').dataset.foodId, 1);
            renderCartPage();
        });
    });
    container.querySelectorAll('.cart-minus').forEach(btn => {
        btn.addEventListener('click', () => {
            updateCartQty(btn.closest('.cart-item').dataset.foodId, -1);
            renderCartPage();
        });
    });
    container.querySelectorAll('.cart-remove').forEach(btn => {
        btn.addEventListener('click', () => {
            removeFromCart(btn.closest('.cart-item').dataset.foodId);
            renderCartPage();
        });
    });
    document.getElementById('clearCartBtn').addEventListener('click', () => {
        if (confirm('Clear entire cart?')) {
            clearCart();
            renderCartPage();
        }
    });
}

document.addEventListener('DOMContentLoaded', renderCartPage);
</script>
</body>
</html>
