<?php
require_once 'includes.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $menu = load_data('menu');
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $currentImage = '';
        foreach ($menu as $existing) {
            if ($existing['id'] == $id) {
                $currentImage = $existing['image'] ?? '';
                break;
            }
        }
        $item = [
            'id' => $id ?: next_id($menu),
            'name' => trim($_POST['name']),
            'category' => trim($_POST['category']),
            'quantity' => in_array(($_POST['quantity'] ?? 'Normal'), ['Normal', 'Full'], true) ? $_POST['quantity'] : 'Normal',
            'price' => (float)$_POST['price'],
            'tag' => trim($_POST['tag']),
            'description' => trim($_POST['description']),
            'image' => save_menu_image('image', $currentImage),
        ];
        $found = false;
        foreach ($menu as $i => $existing) {
            if ($existing['id'] == $id) { $menu[$i] = $item; $found = true; break; }
        }
        if (!$found) $menu[] = $item;
        save_data('menu', $menu);
        if (empty($_SESSION['flash'])) {
            flash('Menu item saved.');
        }
    }
    if ($action === 'delete') {
        $id = (int)$_POST['id'];
        foreach ($menu as $item) {
            if ($item['id'] == $id) {
                delete_menu_image($item['image'] ?? '');
                break;
            }
        }
        $menu = array_values(array_filter($menu, fn($item) => $item['id'] != $id));
        save_data('menu', $menu);
        flash('Menu item deleted.');
    }
    redirect_to('menu.php');
}
admin_header('Menu Items');
$menu = load_data('menu');
$edit = null;
if (isset($_GET['edit'])) {
    foreach ($menu as $item) if ($item['id'] == (int)$_GET['edit']) $edit = $item;
}
?>
<h1>Menu Items</h1>
<section class="two-col">
    <form class="card form-grid" method="post" enctype="multipart/form-data">
        <h2><?php echo $edit ? 'Edit Item' : 'Add Item'; ?></h2>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($edit['id'] ?? ''); ?>">
        <?php if (!empty($edit['image'])): ?>
            <img class="admin-menu-preview" src="../<?php echo htmlspecialchars($edit['image']); ?>" alt="<?php echo htmlspecialchars($edit['name']); ?>">
        <?php endif; ?>
        <label>Name <input name="name" required value="<?php echo htmlspecialchars($edit['name'] ?? ''); ?>"></label>
        <label>Category <input name="category" required value="<?php echo htmlspecialchars($edit['category'] ?? ''); ?>"></label>
        <label>Food Quantity
            <select name="quantity" required>
                <?php $selectedQuantity = $edit['quantity'] ?? 'Normal'; ?>
                <option value="Normal" <?php echo $selectedQuantity === 'Normal' ? 'selected' : ''; ?>>Normal</option>
                <option value="Full" <?php echo $selectedQuantity === 'Full' ? 'selected' : ''; ?>>Full</option>
            </select>
        </label>
        <label>Price <input type="number" name="price" required value="<?php echo htmlspecialchars($edit['price'] ?? ''); ?>"></label>
        <label>Tag <input name="tag" required value="<?php echo htmlspecialchars($edit['tag'] ?? ''); ?>"></label>
        <label>Product Photo <input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
        <label>Description <textarea name="description" required><?php echo htmlspecialchars($edit['description'] ?? ''); ?></textarea></label>
        <button type="submit">Save Item</button>
    </form>
    <div class="card">
        <h2>All Items</h2>
        <table>
            <tr><th>Photo</th><th>Name</th><th>Quantity</th><th>Price</th><th>Action</th></tr>
            <?php foreach ($menu as $item): ?>
                <tr>
                    <td>
                        <?php if (!empty($item['image'])): ?>
                            <img class="admin-menu-thumb" src="../<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                        <?php else: ?>
                            <span class="admin-menu-empty">No photo</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($item['name']); ?><br><span class="tag"><?php echo htmlspecialchars($item['category']); ?></span></td>
                    <td><span class="quantity-pill"><?php echo htmlspecialchars($item['quantity'] ?? 'Normal'); ?></span></td>
                    <td><?php echo money($item['price']); ?></td>
                    <td class="actions"><a class="btn ghost" href="?edit=<?php echo $item['id']; ?>">Edit</a><form method="post"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?php echo $item['id']; ?>"><button class="secondary" type="submit">Delete</button></form></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>
<?php admin_footer(); ?>
