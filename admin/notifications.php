<?php
require_once 'includes.php';

$notifications = load_data('notifications');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($notifications as $i => $notification) {
        if ($notification['role'] === 'admin') {
            $notifications[$i]['read'] = true;
        }
    }
    save_data('notifications', $notifications);
    flash('Notifications marked as read.');
    redirect_to('notifications.php');
}

admin_header('Notifications');
$items = array_values(array_filter(load_data('notifications'), fn($notification) => $notification['role'] === 'admin'));
$items = array_reverse($items);
?>
<h1>Notifications</h1>
<section class="card">
    <div class="notification-page-head">
        <h2>Recent Admin Alerts</h2>
        <?php if ($items): ?>
            <form method="post">
                <button type="submit" class="secondary">Mark All Read</button>
            </form>
        <?php endif; ?>
    </div>
    <?php if (!$items): ?>
        <div class="notice">No notifications yet.</div>
    <?php else: ?>
        <div class="notification-list">
            <?php foreach ($items as $notification): ?>
                <a class="notification-row <?php echo empty($notification['read']) ? 'unread' : ''; ?>" href="<?php echo htmlspecialchars($notification['link'] ?: '#'); ?>">
                    <div>
                        <strong><?php echo htmlspecialchars($notification['title']); ?></strong>
                        <p><?php echo htmlspecialchars($notification['message']); ?></p>
                    </div>
                    <span><?php echo htmlspecialchars($notification['created_at']); ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php admin_footer(); ?>
