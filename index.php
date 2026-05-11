<?php $page_title = 'Home'; include 'includes/header.php'; $menu = array_slice(load_data('menu'), 0, 4); ?>
<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">Fresh food counter</span>
        <h1>23 Cafe</h1>
        <p>Hot meals, crispy snacks, cold drinks, and desserts made for fast lunches, evening hangs, and family takeaway.</p>
        <div class="hero-actions">
            <a class="btn" href="menu.php">Order Now</a>
            <a class="btn ghost" href="contact.php">Book / Contact</a>
        </div>
    </div>
    <div class="hero-panel" aria-hidden="true">
        <div class="plate-scene">
            <span class="steam one"></span>
            <span class="steam two"></span>
            <span class="cup"></span>
            <span class="plate"></span>
            <span class="fork"></span>
        </div>
        <div class="hero-note">
            <strong>Open daily</strong>
            <span><?php echo htmlspecialchars($settings['hours']); ?></span>
        </div>
    </div>
</section>
<button class="service-chat-button" type="button" data-service-chat-open>
    <span class="service-girl-icon" aria-hidden="true">
        <span class="service-girl-face"></span>
    </span>
    <span>Service</span>
</button>
<div class="service-chat-overlay" data-service-chat-overlay></div>
<aside class="service-chat-panel" data-service-chat-panel aria-hidden="true">
    <div class="service-chat-panel-head">
        <div>
            <span class="eyebrow">Live chat</span>
            <h2>Service Chat</h2>
        </div>
        <button class="service-chat-close" type="button" data-service-chat-close aria-label="Close live chat">×</button>
    </div>
    <?php if (is_user_logged_in()): ?>
        <div class="chat-card service-chat-card" data-chat data-chat-role="user" data-chat-endpoint="chat_api.php">
            <div class="chat-head">
                <div>
                    <h2>Chat with Admin</h2>
                </div>
                <span class="status">Online</span>
            </div>
            <div class="chat-box service-chat-box" data-chat-box>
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
                <input name="message" placeholder="Type message..." required autocomplete="off">
                <button type="submit">Send</button>
            </form>
        </div>
    <?php else: ?>
        <div class="service-chat-login">
            <div>
                <h2>Need help?</h2>
                <p>Login to chat with the 23 Cafe admin team.</p>
            </div>
            <a class="btn" href="login.php">Login to Chat</a>
        </div>
    <?php endif; ?>
</aside>
<section class="section">
    <div class="section-head">
        <div>
            <h2>Popular Picks</h2>
            <p>Customer favorites from the 23 Cafe counter.</p>
        </div>
        <a class="btn ghost" href="menu.php">Full Menu</a>
    </div>
    <div class="grid">
            <?php foreach ($menu as $item): ?>
            <article class="card menu-card">
                <?php if (!empty($item['image'])): ?>
                    <img class="menu-photo" src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                <?php else: ?>
                    <div class="menu-visual"></div>
                <?php endif; ?>
                <div class="meta-row">
                    <span class="tag"><?php echo htmlspecialchars($item['tag']); ?></span>
                    <span class="quantity-pill"><?php echo htmlspecialchars($item['quantity'] ?? 'Normal'); ?></span>
                </div>
                <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                <p><?php echo htmlspecialchars($item['description']); ?></p>
                <div class="price"><?php echo money($item['price']); ?></div>
                <form action="cart.php" method="post">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                    <button type="submit">Add to Cart</button>
                </form>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<section class="section two-col">
    <div class="card feature-card">
        <h2>Why 23 Cafe?</h2>
        <p>Clean kitchen, quick preparation, friendly counter service, and everyday affordable combos.</p>
    </div>
    <div class="card feature-card alt">
        <h2>Services</h2>
        <p>Dine-in, takeaway, pre-orders, birthday snack packs, and office meal orders.</p>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
