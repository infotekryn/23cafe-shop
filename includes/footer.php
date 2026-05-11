<?php $settings = load_data('settings'); ?>
</main>
<footer class="site-footer">
    <div>
        <strong>23 Cafe</strong>
        <p>Fresh meals, cool drinks, and fast counter service for dine-in, pickup, and takeaway.</p>
    </div>
    <div>
        <span><?php echo htmlspecialchars($settings['phone']); ?></span>
        <span><?php echo htmlspecialchars($settings['email']); ?></span>
        <span><?php echo htmlspecialchars($settings['hours']); ?></span>
    </div>
</footer>
<script src="assets/js/main.js"></script>
</body>
</html>
