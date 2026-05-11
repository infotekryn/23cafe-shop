<?php
require_once 'includes/app.php';
require_user();
$items = cart_items();
if (!$items) { flash('Cart empty.'); redirect_to('menu.php'); }
$user = current_user_record();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orders = load_data('orders');
    $orderId = next_id($orders);
    $orders[] = [
        'id' => $orderId,
        'user_id' => $user['id'],
        'customer' => trim($_POST['name']),
        'phone' => trim($_POST['phone']),
        'address' => trim($_POST['address']),
        'type' => $_POST['type'],
        'status' => 'Pending',
        'items' => $items,
        'total' => cart_total(),
        'created_at' => date('Y-m-d H:i'),
    ];
    save_data('orders', $orders);
    add_notification('admin', 0, 'New order received', $user['name'] . ' placed order #' . $orderId . '.', 'orders.php');
    add_notification('user', $user['id'], 'Order placed', 'Your order #' . $orderId . ' was placed successfully.', 'dashboard.php');
    unset($_SESSION['cart']);
    flash('Order placed successfully.');
    redirect_to('dashboard.php');
}
$page_title = 'Checkout';
include 'includes/header.php';
?>
<section class="page-title"><span class="eyebrow">Final step</span><h1>Checkout</h1><p>Confirm your delivery or pickup details.</p></section>
<section class="section two-col">
    <form class="card form-grid" method="post">
        <label>Name <input name="name" required value="<?php echo htmlspecialchars($user['name']); ?>"></label>
        <label>Phone <input name="phone" required value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"></label>
        <label>Address <textarea name="address" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea></label>
        <label>Order Type
            <select name="type"><option>Delivery</option><option>Pickup</option><option>Dine-in</option></select>
        </label>
        <button type="submit">Place Order</button>
    </form>
    <div class="card">
        <h2>Order Summary</h2>
        <?php foreach ($items as $item): ?>
            <p><?php echo htmlspecialchars($item['name']); ?> x <?php echo $item['qty']; ?> - <?php echo money($item['line_total']); ?></p>
        <?php endforeach; ?>
        <h3>Total: <?php echo money(cart_total()); ?></h3>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
