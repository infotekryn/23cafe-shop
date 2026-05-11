<?php
require_once __DIR__ . '/../includes/app.php';
if (is_admin_logged_in()) redirect_to('index.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $settings = load_data('settings');
    if (strtolower(trim($_POST['email'])) === strtolower($settings['admin_email']) && password_verify($_POST['password'], $settings['admin_password'])) {
        unset($_SESSION['user']);
        $_SESSION['admin'] = ['email' => $settings['admin_email']];
        flash('Admin logged in.');
        redirect_to('index.php');
    }
    flash('Invalid admin login.');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | 23 Cafe</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<main>
    <?php echo flash(); ?>
    <section class="page-title"><h1>Admin Login</h1><p>Demo: admin@23cafe.test / admin123</p></section>
    <section class="section">
        <form class="card form-grid" method="post" style="max-width:520px">
            <label>Email <input type="email" name="email" required></label>
            <label>Password <input type="password" name="password" required></label>
            <button type="submit">Login</button>
        </form>
    </section>
</main>
</body>
</html>
