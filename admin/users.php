<?php require_once 'includes.php'; admin_header('Users'); $users = load_data('users'); ?>
<h1>Users</h1>
<section class="card">
    <table>
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Address</th></tr>
        <?php foreach ($users as $user): ?>
            <tr><td><?php echo $user['id']; ?></td><td><?php echo htmlspecialchars($user['name']); ?></td><td><?php echo htmlspecialchars($user['email']); ?></td><td><?php echo htmlspecialchars($user['phone'] ?? ''); ?></td><td><?php echo htmlspecialchars($user['address'] ?? ''); ?></td></tr>
        <?php endforeach; ?>
    </table>
</section>
<?php admin_footer(); ?>
