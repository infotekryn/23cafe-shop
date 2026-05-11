<?php
require_once __DIR__ . '/app.php';
$settings = load_data('settings');
$page_title = $page_title ?? SITE_NAME;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($page_title); ?> | <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <a class="brand" href="index.php">
        <span class="brand-mark">
            <img src="assets/img/WhatsApp%20Image%202026-05-11%20at%2013.11.03.jpeg" alt="23 Cafe logo">
        </span>
        <span class="brand-copy"><strong>23 Cafe</strong><small>Fresh kitchen</small></span>
    </a>
    <?php if (is_user_logged_in()): ?>
        <a class="notify-icon-link" href="notifications.php" aria-label="Notifications" title="Notifications" data-notify-icon data-notify-role="user" data-notify-endpoint="notification_api.php">
            <span class="notify-bell" aria-hidden="true">
                <svg viewBox="0 0 24 24" focusable="false">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    <path d="M12 2v1.5"></path>
                </svg>
            </span>
            <span class="notify-badge" data-notify-count>0</span>
        </a>
    <?php endif; ?>
    <button class="menu-toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="main-nav">
        <svg class="menu-icon menu-icon-open" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <path d="M4 7h16"></path>
            <path d="M4 12h16"></path>
            <path d="M4 17h16"></path>
        </svg>
        <svg class="menu-icon menu-icon-close" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <path d="M6 6l12 12"></path>
            <path d="M18 6 6 18"></path>
        </svg>
    </button>
    <nav class="main-nav" id="main-nav" data-nav-menu>
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
        <a href="cart.php">Cart (<?php echo cart_count(); ?>)</a>
        <?php if (is_user_logged_in()): ?>
            <a href="dashboard.php">My Panel</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
        <span class="nav-company-name">POWERD BY TEKTYN</span>
    </nav>
</header>
<main>
<?php echo flash(); ?>
