<?php
require_once 'includes/app.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $settings = load_data('settings');
    if (strtolower($email) === strtolower($settings['admin_email']) && password_verify($password, $settings['admin_password'])) {
        unset($_SESSION['user']);
        $_SESSION['admin'] = ['email' => $settings['admin_email']];
        flash('Admin logged in.');
        redirect_to('admin/index.php');
    }

    $users = load_data('users');
    foreach ($users as $user) {
        if (strtolower($user['email']) === strtolower($email) && password_verify($password, $user['password'])) {
            unset($_SESSION['admin']);
            $_SESSION['user'] = ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email']];
            flash('Welcome back, ' . $user['name'] . '.');
            redirect_to('dashboard.php');
        }
    }
    flash('Invalid login details.');
}
$page_title = 'Login';
include 'includes/header.php';
?>
<section class="login-shell">
    <div class="login-intro">
        <span class="eyebrow">Account access</span>
        <h1>Login to 23 Cafe</h1>
        <p>Access your customer orders or continue to the admin panel using the authorized account details.</p>
        <div class="login-demo">
            <strong>Demo access</strong>
            <span>User: user@23cafe.test / user123</span>
            <span>Admin: admin@23cafe.test / admin123</span>
        </div>
    </div>
    <form class="card form-grid login-card" method="post">
        <h2>Sign in</h2>
        <label>Email <input type="email" name="email" required autocomplete="email"></label>
        <label>Password <input type="password" name="password" required autocomplete="current-password"></label>
        <button type="submit">Login</button>
        <p class="login-note">Don&apos;t have an account? <a href="register.php">Sign up</a></p>
    </form>
</section>
<?php include 'includes/footer.php'; ?>
