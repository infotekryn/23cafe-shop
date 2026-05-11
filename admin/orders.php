<?php
require_once 'includes.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orders = load_data('orders');
    foreach ($orders as $i => $order) {
        if ($order['id'] == (int)$_POST['id']) {
            $oldStatus = $order['status'];
            $newStatus = $_POST['status'];
            $orders[$i]['status'] = $newStatus;
            if ($oldStatus !== $newStatus) {
                $message = 'Your order #' . $order['id'] . ' is now ' . strtolower($newStatus) . '.';
                if ($newStatus === 'Confirmed') {
                    $message = 'Your order #' . $order['id'] . ' has been confirmed.';
                }
                if ($newStatus === 'Delivered') {
                    $message = 'Your order #' . $order['id'] . ' has been delivered.';
                }
                add_notification('user', $order['user_id'], 'Order ' . $newStatus, $message, 'dashboard.php');
            }
            break;
        }
    }
    save_data('orders', $orders);
    flash('Order status updated.');
    redirect_to('orders.php');
}
admin_header('Orders');
$orders = array_reverse(load_data('orders'));
?>
<h1>Orders</h1>
<section class="card">
    <table>
        <tr><th>ID</th><th>Customer</th><th>Items</th><th>Total</th><th>Status</th></tr>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td>#<?php echo $order['id']; ?><br><?php echo htmlspecialchars($order['created_at']); ?></td>
                <td><?php echo htmlspecialchars($order['customer']); ?><br><?php echo htmlspecialchars($order['phone']); ?><br><?php echo htmlspecialchars($order['address']); ?></td>
                <td><?php foreach ($order['items'] as $item) echo htmlspecialchars($item['name']) . ' x ' . $item['qty'] . '<br>'; ?></td>
                <td><?php echo money($order['total']); ?><br><?php echo htmlspecialchars($order['type']); ?></td>
                <td>
                    <form method="post" class="form-grid">
                        <input type="hidden" name="id" value="<?php echo $order['id']; ?>">
                        <select name="status">
                            <?php foreach (['Pending','Confirmed','Preparing','Ready','Delivered','Cancelled'] as $status): ?>
                                <option <?php echo $order['status'] === $status ? 'selected' : ''; ?>><?php echo $status; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit">Update</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</section>
<?php admin_footer(); ?>
