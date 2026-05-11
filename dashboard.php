<?php require_once 'includes/app.php'; require_user(); $page_title = 'My Panel'; include 'includes/header.php'; $user = current_user_record(); $orders = array_reverse(array_filter(load_data('orders'), fn($o) => $o['user_id'] == $user['id'])); $offers = active_offers(); ?>
<section class="page-title"><span class="eyebrow">My 23 Cafe</span><h1>User Panel</h1><p>Welcome, <?php echo htmlspecialchars($user['name']); ?>.</p></section>
<section class="section user-offer-section">
    <div class="section-head">
        <div>
            <span class="eyebrow">Special offers</span>
            <h2>Available Offers</h2>
            <p>Deals currently available for 23 Cafe customers.</p>
        </div>
        <a class="btn ghost" href="menu.php">Order Now</a>
    </div>
    <?php if (!$offers): ?>
        <div class="notice">No offers available right now.</div>
    <?php else: ?>
    <div class="offer-grid">
        <?php foreach ($offers as $offer): ?>
            <article class="offer-card">
                <?php if (!empty($offer['image'])): ?>
                    <img class="offer-photo" src="<?php echo htmlspecialchars($offer['image']); ?>" alt="<?php echo htmlspecialchars($offer['title']); ?>">
                <?php endif; ?>
                <span class="offer-badge"><?php echo htmlspecialchars($offer['discount']); ?></span>
                <h3><?php echo htmlspecialchars($offer['title']); ?></h3>
                <p><?php echo htmlspecialchars($offer['description']); ?></p>
                <?php $offerPrice = (float)($offer['price'] ?? 0); ?>
                <strong class="offer-price"><?php echo $offerPrice > 0 ? money($offerPrice) : 'Price pending'; ?></strong>
                <small><?php echo !empty($offer['valid_until']) ? 'Valid until ' . htmlspecialchars($offer['valid_until']) : 'Limited time offer'; ?></small>
                <form action="cart.php" method="post">
                    <input type="hidden" name="action" value="add_offer">
                    <input type="hidden" name="id" value="<?php echo (int)$offer['id']; ?>">
                    <button type="submit">Add Cart</button>
                </form>
            </article>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</section>
<section class="section two-col">
    <div class="card">
        <h2>Profile</h2>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone'] ?? ''); ?></p>
        <p><strong>Address:</strong> <?php echo htmlspecialchars($user['address'] ?? ''); ?></p>
        <a class="btn" href="menu.php">Order Again</a>
    </div>
    <div class="card">
        <h2>Orders</h2>
        <?php if (!$orders): ?>
            <p>No orders yet.</p>
        <?php else: ?>
            <?php foreach ($orders as $order): ?>
                <p><strong>#<?php echo $order['id']; ?></strong> <?php echo money($order['total']); ?> <span class="status"><?php echo htmlspecialchars($order['status']); ?></span><br><?php echo htmlspecialchars($order['created_at']); ?></p>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
<section class="section">
    <div class="card chat-card" data-chat data-chat-role="user" data-chat-endpoint="chat_api.php">
        <div class="chat-head">
            <div>
                <span class="eyebrow">Live chat</span>
                <h2>Chat with Admin</h2>
            </div>
            <span class="status">Online</span>
        </div>
        <div class="chat-box" data-chat-box>
            <p class="chat-empty">Loading chat...</p>
        </div>
        <label class="chat-language">Language
            <select name="language" data-chat-language>
                <option value="en">English</option>
                <option value="ta">Tamil</option>
                <option value="si">Sinhala</option>
            </select>
        </label>
        <form class="chat-form" data-chat-form>
            <input name="message" placeholder="Type your message..." required autocomplete="off">
            <button type="submit">Send</button>
        </form>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
