<?php
require_once 'includes/app.php';
require_user();

$user = current_user_record();
$notifications = load_data('notifications');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($notifications as $i => $notification) {
        if ($notification['role'] === 'user' && (int)$notification['user_id'] === (int)$user['id']) {
            $notifications[$i]['read'] = true;
        }
    }
    save_data('notifications', $notifications);
    flash('Notifications marked as read.');
    redirect_to('notifications.php');
}

$items = array_values(array_filter($notifications, fn($notification) => $notification['role'] === 'user' && (int)$notification['user_id'] === (int)$user['id']));
$items = array_reverse($items);

$page_title = 'Notifications';
include 'includes/header.php';
?>
<section class="page-title">
    <span class="eyebrow">Updates</span>
    <h1>Notifications</h1>
    <p>Order updates, live chat replies, and account alerts from 23 Cafe.</p>
</section>
<section class="section">
    <div class="notification-page-head">
        <h2>Recent Notifications</h2>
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
<?php include 'includes/footer.php'; ?>
