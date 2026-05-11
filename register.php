<?php
require_once 'includes/app.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['password'] !== ($_POST['confirm_password'] ?? '')) {
        flash('Passwords do not match.');
        redirect_to('register.php');
    }

    $users = load_data('users');
    foreach ($users as $user) {
        if (strtolower($user['email']) === strtolower(trim($_POST['email']))) {
            flash('Email already registered.');
            redirect_to('register.php');
        }
    }
    $new = [
        'id' => next_id($users),
        'name' => trim($_POST['name']),
        'email' => trim($_POST['email']),
        'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
        'phone' => '',
        'address' => '',
    ];
    $users[] = $new;
    save_data('users', $users);
    $_SESSION['user'] = ['id' => $new['id'], 'name' => $new['name'], 'email' => $new['email']];
    flash('Account created.');
    redirect_to('dashboard.php');
}
$page_title = 'Register';
include 'includes/header.php';
?>
<section class="login-shell register-shell">
    <div class="login-intro">
        <span class="eyebrow">Join 23 Cafe</span>
        <h1>Create Account</h1>
        <p>Create your 23 Cafe account to place orders faster, save your details, and track your order history.</p>
    </div>
    <form class="card form-grid login-card register-card" method="post">
        <h2>Sign up</h2>
        <label>Name <input name="name" required></label>
        <label>Email <input type="email" name="email" required autocomplete="email"></label>
        <label>New Password <input type="password" name="password" required minlength="6" autocomplete="new-password"></label>
        <label>Confirm Password <input type="password" name="confirm_password" required minlength="6" autocomplete="new-password"></label>
        <button type="submit">Create Account</button>
        <p class="login-note">Already have an account? <a href="login.php">Login</a></p>
    </form>
</section>
<?php include 'includes/footer.php'; ?>
