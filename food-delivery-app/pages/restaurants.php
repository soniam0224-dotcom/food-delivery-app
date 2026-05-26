<?php
$base = '../';
$currentPage = 'restaurants';
$pageTitle = 'Restaurants';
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
            <h1>Restaurants</h1>
            <p>Browse and order from the best places near you</p>
        </div>
    </div>

    <section class="section" style="padding-top:0">
        <div class="container">
            <form class="search-bar" id="restaurantSearch" style="max-width:100%;margin-bottom:1.5rem">
                <input type="search" id="searchInput" placeholder="Search restaurants..." value="">
                <button type="submit">Search</button>
            </form>

            <div class="filters" id="categoryFilters"></div>
            <div class="restaurant-grid" id="restaurantList"></div>
            <div id="searchResults" style="margin-top:2rem;display:none">
                <h2 class="section-title" style="margin-bottom:1rem">Matching dishes</h2>
                <div class="food-grid" id="foodSearchResults"></div>
            </div>
        </div>
    </section>
</main>

<?php include $base . 'includes/footer.php'; ?>
<script src="<?php echo $base; ?>assets/js/data.js"></script>
<script src="<?php echo $base; ?>assets/js/cart.js"></script>
<script src="<?php echo $base; ?>assets/js/app.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const base = window.APP_BASE;
    const params = new URLSearchParams(window.location.search);
    let activeCategory = params.get('category') ? Number(params.get('category')) : null;
    let searchQuery = params.get('q') || '';
    const searchInput = document.getElementById('searchInput');
    if (searchQuery) searchInput.value = searchQuery;

    function renderFilters() {
        let html = `<button type="button" class="filter-chip ${!activeCategory ? 'active' : ''}" data-cat="">All</button>`;
        html += APP_DATA.categories.map(c =>
            `<button type="button" class="filter-chip ${activeCategory === c.id ? 'active' : ''}" data-cat="${c.id}">${c.icon} ${c.name}</button>`
        ).join('');
        document.getElementById('categoryFilters').innerHTML = html;

        document.getElementById('categoryFilters').addEventListener('click', (e) => {
            const btn = e.target.closest('.filter-chip');
            if (!btn) return;
            activeCategory = btn.dataset.cat ? Number(btn.dataset.cat) : null;
            renderFilters();
            renderList();
        });
    }

    function renderList() {
        let restaurants = searchRestaurants(searchInput.value || searchQuery);

        if (activeCategory) {
            const foodRestIds = new Set(
                getFoodsByCategory(activeCategory).map(f => f.restaurant_id)
            );
            restaurants = restaurants.filter(r => foodRestIds.has(r.id));
        }

        const listEl = document.getElementById('restaurantList');
        if (!restaurants.length) {
            listEl.innerHTML = '<div class="empty-state"><div class="icon">🔍</div><h3>No restaurants found</h3><p>Try a different search</p></div>';
        } else {
            listEl.innerHTML = restaurants.map(r => renderRestaurantCard(r, base)).join('');
        }

        const q = (searchInput.value || searchQuery).trim();
        const foods = q ? searchFoods(q) : [];
        const searchBlock = document.getElementById('searchResults');
        const foodsEl = document.getElementById('foodSearchResults');
        if (foods.length && q) {
            searchBlock.style.display = 'block';
            foodsEl.innerHTML = foods.map(f => renderFoodCard(f, base)).join('');
            bindFoodCardActions(foodsEl);
        } else {
            searchBlock.style.display = 'none';
        }
    }

    document.getElementById('restaurantSearch').addEventListener('submit', (e) => {
        e.preventDefault();
        searchQuery = searchInput.value;
        renderList();
    });

    renderFilters();
    renderList();
});
</script>
</body>
</html>
