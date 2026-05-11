<?php
require_once 'includes/app.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    if ($action === 'add' && $id) {
        $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
        flash('Item added to cart.');
    }
    if ($action === 'add_offer' && $id) {
        $offerFound = false;
        foreach (active_offers() as $offer) {
            if ((int)$offer['id'] === $id) {
                $offerFound = true;
                break;
            }
        }
        if ($offerFound) {
            $_SESSION['offer_cart'][$id] = ($_SESSION['offer_cart'][$id] ?? 0) + 1;
            flash('Offer added to cart.');
        } else {
            flash('This offer is not available right now.');
        }
    }
    if ($action === 'update') {
        foreach (($_POST['qty'] ?? []) as $itemId => $qty) {
            $qty = max(0, (int)$qty);
            if ($qty === 0) unset($_SESSION['cart'][$itemId]);
            else $_SESSION['cart'][$itemId] = $qty;
        }
        foreach (($_POST['offer_qty'] ?? []) as $itemId => $qty) {
            $qty = max(0, (int)$qty);
            if ($qty === 0) unset($_SESSION['offer_cart'][$itemId]);
            else $_SESSION['offer_cart'][$itemId] = $qty;
        }
        flash('Cart updated.');
    }
    if ($action === 'clear') {
        unset($_SESSION['cart']);
        unset($_SESSION['offer_cart']);
        flash('Cart cleared.');
    }
    redirect_to('cart.php');
}
$page_title = 'Cart';
include 'includes/header.php';
$items = cart_items();
?>
<section class="page-title"><span class="eyebrow">Order basket</span><h1>Your Cart</h1><p>Review items before checkout.</p></section>
<section class="section">
    <?php if (!$items): ?>
        <div class="notice">Your cart is empty. <a href="menu.php">Add items from the menu.</a></div>
    <?php else: ?>
        <form method="post">
            <input type="hidden" name="action" value="update">
            <table>
                <tr><th>Item</th><th>Price</th><th>Qty</th><th>Total</th></tr>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['name']); ?><?php if (($item['type'] ?? '') === 'offer'): ?><br><span class="tag">Offer</span><?php endif; ?></td>
                        <td><?php echo money($item['price']); ?></td>
                        <td>
                            <?php if (($item['type'] ?? '') === 'offer'): ?>
                                <input style="max-width:90px" type="number" min="0" name="offer_qty[<?php echo (int)str_replace('offer-', '', $item['id']); ?>]" value="<?php echo $item['qty']; ?>">
                            <?php else: ?>
                                <input style="max-width:90px" type="number" min="0" name="qty[<?php echo $item['id']; ?>]" value="<?php echo $item['qty']; ?>">
                            <?php endif; ?>
                        </td>
                        <td><?php echo money($item['line_total']); ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr><th colspan="3">Grand Total</th><th><?php echo money(cart_total()); ?></th></tr>
            </table>
            <div class="actions" style="margin-top:16px">
                <button type="submit">Update Cart</button>
                <a class="btn secondary" href="checkout.php">Checkout</a>
            </div>
        </form>
        <form method="post" style="margin-top:10px"><input type="hidden" name="action" value="clear"><button class="secondary" type="submit">Clear Cart</button></form>
    <?php endif; ?>
</section>
<?php include 'includes/footer.php'; ?>
