<?php
$base = '../';
$currentPage = 'restaurants';
$pageTitle = 'Menu';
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
    <div class="container section">
        <a href="restaurants.php" style="color:var(--primary);font-size:0.9rem;font-weight:500">← Back to restaurants</a>
        <div id="restaurantBanner"></div>
        <div class="section-header" style="margin-top:1.5rem">
            <h2 class="section-title">Menu</h2>
        </div>
        <div class="food-grid" id="menuFoods"></div>
    </div>
</main>

<?php include $base . 'includes/footer.php'; ?>
<script src="<?php echo $base; ?>assets/js/data.js"></script>
<script src="<?php echo $base; ?>assets/js/cart.js"></script>
<script src="<?php echo $base; ?>assets/js/app.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const id = new URLSearchParams(window.location.search).get('id');
    const restaurant = getRestaurant(id);

    if (!restaurant) {
        document.querySelector('.container.section').innerHTML =
            '<div class="empty-state"><h3>Restaurant not found</h3><a href="restaurants.php" class="btn btn-primary">Browse restaurants</a></div>';
        return;
    }

    document.title = restaurant.name + ' | Foodie';
    document.getElementById('restaurantBanner').innerHTML = `
        <div class="restaurant-banner">
            <div class="restaurant-banner-img" style="background-image:url('${restaurant.image}')"></div>
            <div class="restaurant-banner-body">
                <h1>${restaurant.name}</h1>
                <div class="restaurant-meta">
                    <span class="rating">★ ${restaurant.rating}</span>
                    <span>${restaurant.delivery_time}</span>
                    <span>${restaurant.address}</span>
                </div>
                <p style="color:var(--gray);margin-top:0.5rem">${restaurant.description}</p>
            </div>
        </div>
    `;

    const foods = getFoodsByRestaurant(id);
    const el = document.getElementById('menuFoods');
    if (!foods.length) {
        el.innerHTML = '<div class="empty-state"><p>No menu items yet</p></div>';
    } else {
        el.innerHTML = foods.map(f => renderFoodCard(f, window.APP_BASE)).join('');
        bindFoodCardActions(el);
    }
});
</script>
</body>
</html>
