<?php $page_title = 'Menu'; include 'includes/header.php'; $menu = load_data('menu'); $categories = array_values(array_unique(array_column($menu, 'category'))); ?>
<section class="page-title">
    <span class="eyebrow">Fresh today</span>
    <h1>Menu</h1>
    <p>Choose your food, filter by category, and add your favorites to cart.</p>
</section>
<section class="section">
    <div class="filters">
        <button class="filter active" data-filter="All" type="button">All</button>
        <?php foreach ($categories as $cat): ?>
            <button class="filter" data-filter="<?php echo htmlspecialchars($cat); ?>" type="button"><?php echo htmlspecialchars($cat); ?></button>
        <?php endforeach; ?>
    </div>
    <div class="grid">
        <?php foreach ($menu as $item): ?>
            <article class="card menu-card" data-category="<?php echo htmlspecialchars($item['category']); ?>">
                <?php if (!empty($item['image'])): ?>
                    <img class="menu-photo" src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                <?php else: ?>
                    <div class="menu-visual"></div>
                <?php endif; ?>
                <div class="meta-row">
                    <span class="tag"><?php echo htmlspecialchars($item['category']); ?> / <?php echo htmlspecialchars($item['tag']); ?></span>
                    <span class="quantity-pill"><?php echo htmlspecialchars($item['quantity'] ?? 'Normal'); ?></span>
                </div>
                <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                <p><?php echo htmlspecialchars($item['description']); ?></p>
                <div class="price"><?php echo money($item['price']); ?></div>
                <form action="cart.php" method="post" class="actions">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                    <button type="submit">Add to Cart</button>
                </form>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
