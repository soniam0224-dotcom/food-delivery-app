<?php
$base = '../';
$adminPage = 'restaurants';
$pageTitle = 'Manage Restaurants';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> | Foodie Admin</title>
    <link rel="stylesheet" href="<?php echo $base; ?>assets/css/admin.css">
</head>
<body class="admin-body" data-admin-page="restaurants">
<script>window.APP_BASE = '<?php echo $base; ?>';</script>
<script>if (!localStorage.getItem('foodie_admin')) location.href='login.php';</script>

<div class="admin-layout">
    <?php include $base . 'includes/admin-sidebar.php'; ?>
    <div class="admin-main">
        <header class="admin-topbar">
            <div style="display:flex;align-items:center">
                <button type="button" class="admin-toggle">☰</button>
                <h1>Restaurants</h1>
            </div>
            <button type="button" class="btn-admin" onclick="alert('Add your PHP form handler here')">+ Add restaurant</button>
        </header>
        <div class="admin-content">
            <div class="admin-card">
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr><th>Image</th><th>Name</th><th>Rating</th><th>Delivery</th><th>Status</th><th>Actions</th></tr>
                        </thead>
                        <tbody id="restaurantsTableBody"></tbody>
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
