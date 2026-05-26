<?php
$base = '../';
$adminPage = 'users';
$pageTitle = 'Manage Users';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> | Foodie Admin</title>
    <link rel="stylesheet" href="<?php echo $base; ?>assets/css/admin.css">
</head>
<body class="admin-body" data-admin-page="users">
<script>window.APP_BASE = '<?php echo $base; ?>';</script>
<script>if (!localStorage.getItem('foodie_admin')) location.href='login.php';</script>

<div class="admin-layout">
    <?php include $base . 'includes/admin-sidebar.php'; ?>
    <div class="admin-main">
        <header class="admin-topbar">
            <div style="display:flex;align-items:center">
                <button type="button" class="admin-toggle">☰</button>
                <h1>Users</h1>
            </div>
        </header>
        <div class="admin-content">
            <div class="admin-card">
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th></tr>
                        </thead>
                        <tbody id="usersTableBody"></tbody>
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
