<?php
$base = '../';
$currentPage = 'register';
$pageTitle = 'Register';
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

<main class="auth-page">
    <div class="auth-card">
        <h1>Create account</h1>
        <p class="subtitle">Sign up to start ordering</p>
        <form id="registerForm" novalidate>
            <div class="form-group">
                <label for="name">Full name</label>
                <input type="text" id="name" name="name" placeholder="Your name" required>
                <p class="form-error" id="nameError"></p>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="you@email.com" required>
                <p class="form-error" id="emailError"></p>
            </div>
            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="tel" id="phone" name="phone" placeholder="10-digit mobile" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" minlength="6" required>
                <p class="form-error" id="passwordError"></p>
            </div>
            <div class="form-group">
                <label for="confirm">Confirm password</label>
                <input type="password" id="confirm" name="confirm" required>
                <p class="form-error" id="confirmError"></p>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Register</button>
        </form>
        <p class="auth-footer">Already have an account? <a href="login.php">Login</a></p>
    </div>
</main>

<?php include $base . 'includes/footer.php'; ?>
<script src="<?php echo $base; ?>assets/js/data.js"></script>
<script src="<?php echo $base; ?>assets/js/cart.js"></script>
<script src="<?php echo $base; ?>assets/js/app.js"></script>
<script>
document.getElementById('registerForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const password = document.getElementById('password').value;
    const confirm = document.getElementById('confirm').value;

    document.querySelectorAll('.form-error').forEach(el => el.textContent = '');
    let valid = true;

    if (!name) { document.getElementById('nameError').textContent = 'Name required'; valid = false; }
    if (!email) { document.getElementById('emailError').textContent = 'Email required'; valid = false; }
    if (password.length < 6) { document.getElementById('passwordError').textContent = 'Min 6 characters'; valid = false; }
    if (password !== confirm) { document.getElementById('confirmError').textContent = 'Passwords do not match'; valid = false; }
    if (!valid) return;

    setCurrentUser({ id: Date.now(), name, email, phone, address: '' });
    showToast('Account created!');
    setTimeout(() => { window.location.href = window.APP_BASE + 'index.php'; }, 600);
});
</script>
</body>
</html>
