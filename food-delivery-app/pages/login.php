<?php
$base = '../';
$currentPage = 'login';
$pageTitle = 'Login';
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
        <h1>Welcome back</h1>
        <p class="subtitle">Login to order your favourite food</p>
        <form id="loginForm" novalidate>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="john@example.com" required>
                <p class="form-error" id="emailError"></p>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Your password" required>
                <p class="form-error" id="passwordError"></p>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Login</button>
        </form>
        <p class="auth-footer">New here? <a href="register.php">Create an account</a></p>
        <p class="auth-footer" style="margin-top:0.75rem;font-size:0.8rem">Demo: john@example.com / any password (frontend only)</p>
    </div>
</main>

<?php include $base . 'includes/footer.php'; ?>
<script src="<?php echo $base; ?>assets/js/data.js"></script>
<script src="<?php echo $base; ?>assets/js/cart.js"></script>
<script src="<?php echo $base; ?>assets/js/app.js"></script>
<script>
document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    document.getElementById('emailError').textContent = '';
    document.getElementById('passwordError').textContent = '';

    if (!email) {
        document.getElementById('emailError').textContent = 'Email is required';
        return;
    }
    if (!password) {
        document.getElementById('passwordError').textContent = 'Password is required';
        return;
    }

    setCurrentUser({
        id: 2,
        name: email.includes('john') ? 'John Doe' : 'Foodie User',
        email: email,
        phone: '9123456780',
        address: '12 Park Avenue, City Center'
    });
    showToast('Logged in successfully!');

    const params = new URLSearchParams(window.location.search);
    const redirect = params.get('redirect');
    setTimeout(() => {
        window.location.href = redirect ? redirect : (window.APP_BASE + 'index.php');
    }, 500);
});
</script>
</body>
</html>
