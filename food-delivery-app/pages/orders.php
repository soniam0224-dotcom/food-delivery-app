<?php
$base = '../';
$currentPage = 'orders';
$pageTitle = 'My Orders';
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
            <h1>My orders</h1>
            <p>Track your past and current orders</p>
        </div>
    </div>

    <section class="section" style="padding-top:0">
        <div class="container" id="ordersList"></div>
    </section>
</main>

<?php include $base . 'includes/footer.php'; ?>
<script src="<?php echo $base; ?>assets/js/data.js"></script>
<script src="<?php echo $base; ?>assets/js/cart.js"></script>
<script src="<?php echo $base; ?>assets/js/app.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!isLoggedIn()) {
        window.location.href = 'login.php?redirect=' + encodeURIComponent('orders.php');
        return;
    }

    if (new URLSearchParams(window.location.search).get('placed')) {
        showToast('Order placed successfully!');
    }

    const orders = getOrders();
    const el = document.getElementById('ordersList');

    const demoOrder = {
        id: 1001,
        restaurant_name: 'Pizza Palace',
        total: 598,
        status: 'delivered',
        created_at: '2025-05-20T12:00:00',
        items: [
            { food_name: 'Margherita Pizza', quantity: 1, price: 249 },
            { food_name: 'Farmhouse Pizza', quantity: 1, price: 349 }
        ],
        delivery_address: '12 Park Avenue, City Center'
    };

    const allOrders = orders.length ? orders : [];
    const showDemo = !orders.length;
    const list = showDemo ? [demoOrder, ...orders] : orders;

    if (!list.length) {
        el.innerHTML = `
            <div class="empty-state">
                <div class="icon">📦</div>
                <h3>No orders yet</h3>
                <p>Order something tasty today!</p>
                <a href="restaurants.php" class="btn btn-primary">Order now</a>
            </div>`;
        return;
    }

    el.innerHTML = list.map(order => {
        const statusClass = 'status-' + (order.status || 'pending').replace(/\s/g, '_');
        const itemsText = (order.items || [])
            .map(i => `${i.food_name} × ${i.quantity}`)
            .join(', ');
        const date = new Date(order.created_at).toLocaleString('en-IN', {
            day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit'
        });
        return `
            <article class="order-card">
                <div class="order-card-header">
                    <span class="order-id">Order #${order.id}</span>
                    <span class="status-badge ${statusClass}">${order.status}</span>
                </div>
                <p style="font-weight:500;margin-bottom:0.35rem">${order.restaurant_name}</p>
                <p class="order-items-list">${itemsText}</p>
                <p style="font-size:0.85rem;color:var(--gray)">📍 ${order.delivery_address || ''}</p>
                <div class="order-card-footer">
                    <span style="font-size:0.85rem;color:var(--gray)">${date}</span>
                    <span>${formatPrice(order.total)}</span>
                </div>
            </article>
        `;
    }).join('');
});
</script>
</body>
</html>
