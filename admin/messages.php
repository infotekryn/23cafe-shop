<?php require_once 'includes.php'; admin_header('Messages'); $messages = array_reverse(load_data('messages')); ?>
<h1>Messages</h1>
<section class="card">
    <table>
        <tr><th>Date</th><th>Name</th><th>Contact</th><th>Message</th></tr>
        <?php foreach ($messages as $message): ?>
            <tr><td><?php echo htmlspecialchars($message['created_at']); ?></td><td><?php echo htmlspecialchars($message['name']); ?></td><td><?php echo htmlspecialchars($message['email']); ?><br><?php echo htmlspecialchars($message['phone']); ?></td><td><?php echo nl2br(htmlspecialchars($message['message'])); ?></td></tr>
        <?php endforeach; ?>
    </table>
</section>
<?php admin_footer(); ?>
