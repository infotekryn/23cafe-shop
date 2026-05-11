<?php require_once 'includes.php'; admin_header('Dashboard'); $menu = load_data('menu'); $orders = load_data('orders'); $users = load_data('users'); $messages = load_data('messages'); $offers = load_data('offers'); ?>
<h1>Dashboard</h1>
<div class="stats">
    <div class="card stat"><span>Menu Items</span><strong><?php echo count($menu); ?></strong></div>
    <div class="card stat"><span>Orders</span><strong><?php echo count($orders); ?></strong></div>
    <div class="card stat"><span>Users</span><strong><?php echo count($users); ?></strong></div>
    <div class="card stat"><span>Offers</span><strong><?php echo count($offers); ?></strong></div>
</div>
<section class="card" style="margin-top:20px">
    <h2>Latest Orders</h2>
    <table>
        <tr><th>ID</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr>
        <?php foreach (array_slice(array_reverse($orders), 0, 6) as $order): ?>
            <tr><td>#<?php echo $order['id']; ?></td><td><?php echo htmlspecialchars($order['customer']); ?></td><td><?php echo money($order['total']); ?></td><td class="status"><?php echo htmlspecialchars($order['status']); ?></td><td><?php echo htmlspecialchars($order['created_at']); ?></td></tr>
        <?php endforeach; ?>
    </table>
</section>
<?php admin_footer(); ?>
