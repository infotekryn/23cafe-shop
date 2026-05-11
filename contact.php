<?php
require_once 'includes/app.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $messages = load_data('messages');
    $messages[] = ['id' => next_id($messages), 'name' => trim($_POST['name']), 'email' => trim($_POST['email']), 'phone' => trim($_POST['phone']), 'message' => trim($_POST['message']), 'created_at' => date('Y-m-d H:i')];
    save_data('messages', $messages);
    flash('Message sent. We will contact you soon.');
    redirect_to('contact.php');
}
$page_title = 'Contact';
include 'includes/header.php';
$settings = load_data('settings');
?>
<section class="page-title"><span class="eyebrow">Talk to us</span><h1>Contact</h1><p>Message us for pre-orders, delivery, catering, or snack packs.</p></section>
<section class="section two-col">
    <form class="card form-grid compact-contact-form" method="post">
        <label>Name <input name="name" required></label>
        <label>Email <input type="email" name="email" required></label>
        <label>Phone <input name="phone" required></label>
        <label>Message <textarea name="message" required></textarea></label>
        <button type="submit">Send Message</button>
    </form>
    <div class="card feature-card">
        <h2>Visit Us</h2>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($settings['phone']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($settings['email']); ?></p>
        <p><strong>Address:</strong> <?php echo htmlspecialchars($settings['address']); ?></p>
        <p><strong>Hours:</strong> <?php echo htmlspecialchars($settings['hours']); ?></p>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
