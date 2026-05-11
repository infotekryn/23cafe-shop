<?php
require_once 'includes.php';
admin_header('Live Chat');

$users = load_data('users');
$chat = load_data('chat');
$activeUserId = (int)($_GET['user_id'] ?? 0);
if (!$activeUserId && $chat) {
    $last = end($chat);
    $activeUserId = (int)$last['user_id'];
}
if (!$activeUserId && $users) {
    $activeUserId = (int)$users[0]['id'];
}
?>
<h1>Live Chat</h1>
<section class="chat-admin-layout">
    <div class="card chat-thread-list">
        <h2>Customers</h2>
        <div data-chat-threads data-chat-endpoint="../chat_api.php">
            <?php foreach ($users as $user): ?>
                <a class="<?php echo (int)$user['id'] === $activeUserId ? 'active' : ''; ?>" href="?user_id=<?php echo (int)$user['id']; ?>">
                    <strong><?php echo htmlspecialchars($user['name']); ?></strong>
                    <span><?php echo htmlspecialchars($user['email']); ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="card chat-card" data-chat data-chat-role="admin" data-chat-user-id="<?php echo $activeUserId; ?>" data-chat-endpoint="../chat_api.php">
        <div class="chat-head">
            <div>
                <span class="eyebrow">Customer support</span>
                <h2 data-chat-title><?php echo htmlspecialchars(chat_user_name($activeUserId)); ?></h2>
            </div>
            <span class="status">Live</span>
        </div>
        <div class="chat-box" data-chat-box>
            <p class="chat-empty">Loading chat...</p>
        </div>
        <form class="chat-form" data-chat-form>
            <input name="message" placeholder="Reply to customer..." required autocomplete="off" <?php echo $activeUserId ? '' : 'disabled'; ?>>
            <button type="submit" <?php echo $activeUserId ? '' : 'disabled'; ?>>Send</button>
        </form>
    </div>
</section>
<?php admin_footer(); ?>
