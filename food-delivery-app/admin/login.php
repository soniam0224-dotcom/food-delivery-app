<?php
$base = '../';
$pageTitle = 'Admin Login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> | Foodie Admin</title>
    <link rel="stylesheet" href="<?php echo $base; ?>assets/css/admin.css">
</head>
<body class="admin-login-page">
<script>window.APP_BASE = '<?php echo $base; ?>';</script>

<div class="admin-login-card">
    <h1>Admin Login</h1>
    <p>Sign in to manage the food delivery platform</p>
    <form id="adminLoginForm">
        <div class="form-group" style="margin-bottom:1rem">
            <label for="email" style="display:block;font-size:0.85rem;margin-bottom:0.35rem">Email</label>
            <input type="email" id="email" value="admin@foodapp.com" required style="width:100%;padding:0.75rem;border:1px solid #e8e8e8;border-radius:6px">
        </div>
        <div class="form-group" style="margin-bottom:1.25rem">
            <label for="password" style="display:block;font-size:0.85rem;margin-bottom:0.35rem">Password</label>
            <input type="password" id="password" placeholder="Any password (demo)" required style="width:100%;padding:0.75rem;border:1px solid #e8e8e8;border-radius:6px">
        </div>
        <button type="submit" class="btn-admin" style="width:100%">Login</button>
    </form>
    <p style="text-align:center;margin-top:1rem;font-size:0.85rem;color:#686b78">
        <a href="<?php echo $base; ?>index.php" style="color:#e23744">← Back to website</a>
    </p>
</div>

<script src="<?php echo $base; ?>assets/js/app.js"></script>
<script>
if (isAdminLoggedIn()) {
    window.location.href = 'dashboard.php';
}
document.getElementById('adminLoginForm').addEventListener('submit', (e) => {
    e.preventDefault();
    setAdminLoggedIn(true);
    window.location.href = 'dashboard.php';
});
</script>
</body>
</html>
