<?php
$base = '../';
$currentPage = 'profile';
$pageTitle = 'My Profile';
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
            <h1>My profile</h1>
            <p>Manage your account details</p>
        </div>
    </div>

    <section class="section" style="padding-top:0">
        <div class="container">
            <div class="profile-grid" id="profileContent"></div>
        </div>
    </section>
</main>

<?php include $base . 'includes/footer.php'; ?>
<script src="<?php echo $base; ?>assets/js/data.js"></script>
<script src="<?php echo $base; ?>assets/js/cart.js"></script>
<script src="<?php echo $base; ?>assets/js/app.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!isLoggedIn()) {
        window.location.href = 'login.php?redirect=' + encodeURIComponent('profile.php');
        return;
    }

    const user = getCurrentUser();
    const initial = (user.name || 'U').charAt(0).toUpperCase();

    document.getElementById('profileContent').innerHTML = `
        <aside class="profile-sidebar">
            <div class="profile-avatar">${initial}</div>
            <h3>${user.name}</h3>
            <p>${user.email}</p>
        </aside>
        <div class="profile-form-card">
            <h2 style="margin-bottom:1rem;font-size:1.15rem">Edit profile</h2>
            <form id="profileForm">
                <div class="form-group">
                    <label>Full name</label>
                    <input type="text" id="name" value="${user.name || ''}" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" id="email" value="${user.email || ''}" readonly style="background:var(--light-gray)">
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="tel" id="phone" value="${user.phone || ''}">
                </div>
                <div class="form-group">
                    <label>Default address</label>
                    <textarea id="address" rows="3">${user.address || ''}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Save changes</button>
            </form>
        </div>
    `;

    document.getElementById('profileForm').addEventListener('submit', (e) => {
        e.preventDefault();
        user.name = document.getElementById('name').value.trim();
        user.phone = document.getElementById('phone').value.trim();
        user.address = document.getElementById('address').value.trim();
        setCurrentUser(user);
        showToast('Profile updated!');
        setTimeout(() => location.reload(), 800);
    });
});
</script>
</body>
</html>
