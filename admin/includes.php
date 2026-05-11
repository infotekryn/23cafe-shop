<?php
require_once __DIR__ . '/../includes/app.php';

function admin_header($title) {
    require_admin();
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>' . htmlspecialchars($title) . ' | 23 Cafe Admin</title><link rel="stylesheet" href="../assets/css/style.css"></head><body><div class="admin-layout"><aside class="admin-sidebar"><div class="admin-sidebar-head"><div class="admin-brand"><img src="../assets/img/WhatsApp%20Image%202026-05-11%20at%2013.11.03.jpeg" alt="23 Cafe logo"><h2>23 Cafe Admin</h2></div><a class="notify-icon-link admin-notify-icon" href="notifications.php" aria-label="Notifications" title="Notifications" data-notify-icon data-notify-role="admin" data-notify-endpoint="../notification_api.php"><span class="notify-bell" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path><path d="M12 2v1.5"></path></svg></span><span class="notify-badge" data-notify-count>0</span></a><button class="menu-toggle admin-menu-toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="admin-nav"><svg class="menu-icon menu-icon-open" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 7h16"></path><path d="M4 12h16"></path><path d="M4 17h16"></path></svg><svg class="menu-icon menu-icon-close" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 6l12 12"></path><path d="M18 6 6 18"></path></svg></button></div><nav class="admin-nav" id="admin-nav" data-nav-menu><a href="index.php">Dashboard</a><a href="menu.php">Menu Items</a><a href="offers.php">Offers</a><a href="orders.php">Orders</a><a href="users.php">Users</a><a href="messages.php">Messages</a><a href="chat.php">Live Chat</a><a href="notifications.php">Notifications</a><a href="settings.php">Settings</a><a href="logout.php">Logout</a><a href="../index.php">View Site</a><span class="nav-company-name">POWERD BY TEKTYN</span></nav></aside><main class="admin-main">';
    echo flash();
}

function admin_footer() {
    echo '</main></div><script src="../assets/js/main.js"></script></body></html>';
}
?>
