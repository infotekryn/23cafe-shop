<?php
require_once 'includes.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $settings = load_data('settings');
    foreach (['phone','email','address','hours','admin_email'] as $key) $settings[$key] = trim($_POST[$key]);
    if (!empty($_POST['admin_password'])) $settings['admin_password'] = password_hash($_POST['admin_password'], PASSWORD_DEFAULT);
    save_data('settings', $settings);
    flash('Settings saved.');
    redirect_to('settings.php');
}
admin_header('Settings');
$settings = load_data('settings');
?>
<h1>Settings</h1>
<form class="card form-grid" method="post" style="max-width:720px">
    <label>Phone <input name="phone" required value="<?php echo htmlspecialchars($settings['phone']); ?>"></label>
    <label>Email <input type="email" name="email" required value="<?php echo htmlspecialchars($settings['email']); ?>"></label>
    <label>Address <input name="address" required value="<?php echo htmlspecialchars($settings['address']); ?>"></label>
    <label>Opening Hours <input name="hours" required value="<?php echo htmlspecialchars($settings['hours']); ?>"></label>
    <label>Admin Email <input type="email" name="admin_email" required value="<?php echo htmlspecialchars($settings['admin_email']); ?>"></label>
    <label>New Admin Password <input type="password" name="admin_password" placeholder="Leave empty to keep old password"></label>
    <button type="submit">Save Settings</button>
</form>
<?php admin_footer(); ?>
