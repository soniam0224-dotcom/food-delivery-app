<?php
$base = '../';
$pageTitle = 'Checkout';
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
            <h1>Checkout</h1>
            <p>Review details and place your order</p>
        </div>
    </div>

    <section class="section" style="padding-top:0">
        <div class="container" id="checkoutContainer"></div>
    </section>
</main>

<?php include $base . 'includes/footer.php'; ?>
<script src="<?php echo $base; ?>assets/js/data.js"></script>
<script src="<?php echo $base; ?>assets/js/cart.js"></script>
<script src="<?php echo $base; ?>assets/js/app.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!getCart().length) {
        window.location.href = 'cart.php';
        return;
    }

    if (!isLoggedIn()) {
        window.location.href = 'login.php?redirect=' + encodeURIComponent('checkout.php');
        return;
    }

    const user = getCurrentUser();
    const items = getCartDetails();
    const restaurant = items[0].restaurant;
    const total = getCartTotal();

    document.getElementById('checkoutContainer').innerHTML = `
        <div class="cart-layout">
            <div class="profile-form-card">
                <h2 style="margin-bottom:1rem;font-size:1.15rem">Delivery details</h2>
                <form id="checkoutForm">
                    <div class="form-group">
                        <label>Full name</label>
                        <input type="text" id="name" value="${user.name || ''}" required>
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="tel" id="phone" value="${user.phone || ''}" required>
                    </div>
                    <div class="form-group">
                        <label>Delivery address</label>
                        <textarea id="address" rows="3" required>${user.address || ''}</textarea>
                    </div>
                    <div class="form-group">
                        <label>Payment method</label>
                        <select id="payment">
                            <option value="cod">Cash on Delivery</option>
                            <option value="online">Online (demo)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Order notes (optional)</label>
                        <textarea id="notes" rows="2" placeholder="e.g. Ring the bell"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Place order</button>
                </form>
            </div>
            <div class="cart-summary">
                <h3>Order summary</h3>
                <p style="font-weight:600;margin-bottom:0.75rem">${restaurant ? restaurant.name : ''}</p>
                ${items.map(i => `
                    <div class="summary-row">
                        <span>${i.food.name} × ${i.quantity}</span>
                        <span>${formatPrice(i.lineTotal)}</span>
                    </div>
                `).join('')}
                <div class="summary-row total"><span>Total</span><span>${formatPrice(total)}</span></div>
            </div>
        </div>
    `;

    document.getElementById('checkoutForm').addEventListener('submit', (e) => {
        e.preventDefault();
        const address = document.getElementById('address').value.trim();
        if (!address) {
            showToast('Please enter delivery address');
            return;
        }

        const order = {
            user_id: user.id,
            customer_name: document.getElementById('name').value,
            restaurant_id: restaurant.id,
            restaurant_name: restaurant.name,
            items: items.map(i => ({
                food_id: i.food_id,
                food_name: i.food.name,
                quantity: i.quantity,
                price: i.food.price
            })),
            total: total,
            delivery_address: address,
            payment_method: document.getElementById('payment').value,
            notes: document.getElementById('notes').value,
            status: 'pending'
        };

        saveOrder(order);
        clearCart();

        user.address = address;
        user.phone = document.getElementById('phone').value;
        setCurrentUser(user);

        window.location.href = 'orders.php?placed=1';
    });
});
</script>
</body>
</html>
