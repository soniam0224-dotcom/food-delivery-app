<?php
$base = '../';
$adminPage = 'orders';
$pageTitle = 'Manage Orders';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> | Foodie Admin</title>
    <link rel="stylesheet" href="<?php echo $base; ?>assets/css/admin.css">
</head>
<body class="admin-body" data-admin-page="orders">
<script>window.APP_BASE = '<?php echo $base; ?>';</script>
<script>if (!localStorage.getItem('foodie_admin')) location.href='login.php';</script>

<div class="admin-layout">
    <?php include $base . 'includes/admin-sidebar.php'; ?>
    <div class="admin-main">
        <header class="admin-topbar">
            <div style="display:flex;align-items:center">
                <button type="button" class="admin-toggle">☰</button>
                <h1>Orders</h1>
            </div>
        </header>
        <div class="admin-content">
            <div class="admin-card">
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr><th>ID</th><th>Customer</th><th>Restaurant</th><th>Total</th><th>Status</th><th>Date</th><th>Update</th></tr>
                        </thead>
                        <tbody id="ordersTableBody"></tbody>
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
