<?php
$base = '../';
$adminPage = 'dashboard';
$pageTitle = 'Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> | Foodie Admin</title>
    <link rel="stylesheet" href="<?php echo $base; ?>assets/css/admin.css">
</head>
<body class="admin-body" data-admin-page="dashboard">
<script>window.APP_BASE = '<?php echo $base; ?>';</script>
<script>if (!localStorage.getItem('foodie_admin')) location.href='login.php';</script>

<div class="admin-layout">
    <?php include $base . 'includes/admin-sidebar.php'; ?>
    <div class="admin-main">
        <header class="admin-topbar">
            <div style="display:flex;align-items:center">
                <button type="button" class="admin-toggle" aria-label="Menu">☰</button>
                <h1>Dashboard</h1>
            </div>
            <span class="admin-user">Welcome, Admin</span>
        </header>
        <div class="admin-content">
            <div class="stats-grid">
                <div class="stat-card primary"><div class="label">Users</div><div class="value" id="statUsers">0</div></div>
                <div class="stat-card"><div class="label">Restaurants</div><div class="value" id="statRestaurants">0</div></div>
                <div class="stat-card"><div class="label">Food items</div><div class="value" id="statFoods">0</div></div>
                <div class="stat-card green"><div class="label">Total orders</div><div class="value" id="statOrders">0</div></div>
                <div class="stat-card"><div class="label">Pending orders</div><div class="value" id="statPending">0</div></div>
            </div>
            <div class="admin-card">
                <div class="admin-card-header"><h2>Recent orders</h2></div>
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr><th>ID</th><th>Customer</th><th>Restaurant</th><th>Total</th><th>Status</th></tr>
                        </thead>
                        <tbody id="recentOrdersBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo $base; ?>assets/js/data.js"></script>
<script src="<?php echo $base; ?>assets/js/app.js"></script>
<script src="<?php echo $base; ?>assets/js/admin.js"></script>
</body>
</html>
