<?php
$base = '';
$currentPage = 'home';
$pageTitle = 'Order Food Online';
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

<?php include 'includes/navbar.php'; ?>

<main>
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Craving something delicious? We deliver.</h1>
                <p>Discover top restaurants and get your favourite meals delivered fast.</p>
                <form class="search-bar" id="heroSearchForm" action="<?php echo $base; ?>pages/restaurants.php" method="get">
                    <input type="search" name="q" id="heroSearch" placeholder="Search restaurants or dishes..." autocomplete="off">
                    <button type="submit">Search</button>
                </form>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">What's on your mind?</h2>
            </div>
            <div class="category-grid" id="homeCategories"></div>
        </div>
    </section>

    <section class="section" style="padding-top:0">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Popular restaurants</h2>
                <a href="<?php echo $base; ?>pages/restaurants.php" class="section-link">See all →</a>
            </div>
            <div class="restaurant-grid" id="homeRestaurants"></div>
        </div>
    </section>

    <section class="section" style="padding-top:0">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Top picks for you</h2>
            </div>
            <div class="food-grid" id="homeFoods"></div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

<script src="<?php echo $base; ?>assets/js/data.js"></script>
<script src="<?php echo $base; ?>assets/js/cart.js"></script>
<script src="<?php echo $base; ?>assets/js/app.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const base = window.APP_BASE;

    document.getElementById('homeCategories').innerHTML = APP_DATA.categories.map(c => `
        <a href="${base}pages/restaurants.php?category=${c.id}" class="category-card">
            <div class="category-icon" style="background:${c.color}22">${c.icon}</div>
            <span>${c.name}</span>
        </a>
    `).join('');

    document.getElementById('homeRestaurants').innerHTML = APP_DATA.restaurants
        .slice(0, 4)
        .map(r => renderRestaurantCard(r, base))
        .join('');

    const foodsEl = document.getElementById('homeFoods');
    foodsEl.innerHTML = APP_DATA.foods.slice(0, 6).map(f => renderFoodCard(f, base)).join('');
    bindFoodCardActions(foodsEl);
});
</script>
</body>
</html>
