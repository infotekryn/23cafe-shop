<?php
require_once 'includes.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $offers = load_data('offers');
    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $discount = trim($_POST['discount'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $description = trim($_POST['description'] ?? '');
        $validUntil = trim($_POST['valid_until'] ?? '');
        $active = isset($_POST['active']);
        $currentImage = '';
        foreach ($offers as $existing) {
            if ((int)$existing['id'] === $id) {
                $currentImage = $existing['image'] ?? '';
                break;
            }
        }

        if ($title === '' || $discount === '' || $description === '') {
            flash('Please fill all required offer details.');
            redirect_to('offers.php' . ($id ? '?edit=' . $id : ''));
        }

        if ($price <= 0) {
            flash('Please add a valid offer price.');
            redirect_to('offers.php' . ($id ? '?edit=' . $id : ''));
        }

        if (!$currentImage && (empty($_FILES['image']) || ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE)) {
            flash('Product photo is required for offers.');
            redirect_to('offers.php' . ($id ? '?edit=' . $id : ''));
        }

        $image = save_offer_image('image', $currentImage);
        if (!$image) {
            redirect_to('offers.php' . ($id ? '?edit=' . $id : ''));
        }

        $createdAt = date('Y-m-d H:i:s');
        foreach ($offers as $existing) {
            if ((int)$existing['id'] === $id) {
                $createdAt = $existing['created_at'] ?? $createdAt;
                break;
            }
        }

        $offer = [
            'id' => $id ?: next_id($offers),
            'title' => $title,
            'discount' => $discount,
            'price' => $price,
            'description' => $description,
            'valid_until' => $validUntil,
            'active' => $active,
            'image' => $image,
            'created_at' => $createdAt,
        ];

        $found = false;
        foreach ($offers as $i => $existing) {
            if ((int)$existing['id'] === $id) {
                $offers[$i] = $offer;
                $found = true;
                break;
            }
        }

        if (!$found) {
            $offers[] = $offer;
            if ($active) {
                foreach (load_data('users') as $user) {
                    add_notification('user', $user['id'], 'New offer: ' . $title, $discount . ' - ' . $description, 'dashboard.php');
                }
            }
        }

        save_data('offers', $offers);
        flash('Offer saved.');
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        foreach ($offers as $offer) {
            if ((int)$offer['id'] === $id) {
                delete_offer_image($offer['image'] ?? '');
                break;
            }
        }
        $offers = array_values(array_filter($offers, fn($offer) => (int)$offer['id'] !== $id));
        save_data('offers', $offers);
        flash('Offer deleted.');
    }

    redirect_to('offers.php');
}

admin_header('Offers');
$offers = load_data('offers');
$edit = null;
if (isset($_GET['edit'])) {
    foreach ($offers as $offer) {
        if ((int)$offer['id'] === (int)$_GET['edit']) {
            $edit = $offer;
            break;
        }
    }
}
$offers = array_reverse($offers);
?>
<h1>Offers</h1>
<section class="two-col">
    <form class="card form-grid" method="post" enctype="multipart/form-data">
        <h2><?php echo $edit ? 'Edit Offer' : 'Add Offer'; ?></h2>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($edit['id'] ?? ''); ?>">
        <?php if (!empty($edit['image'])): ?>
            <img class="admin-offer-preview" src="../<?php echo htmlspecialchars($edit['image']); ?>" alt="<?php echo htmlspecialchars($edit['title']); ?>">
        <?php endif; ?>
        <label>Offer Title <input name="title" required value="<?php echo htmlspecialchars($edit['title'] ?? ''); ?>" placeholder="Weekend Combo"></label>
        <label>Discount / Deal <input name="discount" required value="<?php echo htmlspecialchars($edit['discount'] ?? ''); ?>" placeholder="20% OFF or Buy 1 Get 1"></label>
        <label>Offer Price <input type="number" name="price" min="1" step="1" required value="<?php echo htmlspecialchars($edit['price'] ?? ''); ?>" placeholder="1200"></label>
        <label>Valid Until <input type="date" name="valid_until" value="<?php echo htmlspecialchars($edit['valid_until'] ?? ''); ?>"></label>
        <label>Product Photo <input type="file" name="image" accept="image/jpeg,image/png,image/webp" <?php echo empty($edit['image']) ? 'required' : ''; ?>></label>
        <label>Description <textarea name="description" required placeholder="Short offer details for customers"><?php echo htmlspecialchars($edit['description'] ?? ''); ?></textarea></label>
        <label class="check-row">
            <input type="checkbox" name="active" <?php echo !isset($edit['active']) || !empty($edit['active']) ? 'checked' : ''; ?>>
            Show this offer to users
        </label>
        <button type="submit">Save Offer</button>
    </form>
    <div class="card">
        <h2>All Offers</h2>
        <?php if (!$offers): ?>
            <div class="notice">No offers yet.</div>
        <?php else: ?>
            <table>
                <tr><th>Offer</th><th>Price</th><th>Status</th><th>Valid Until</th><th>Action</th></tr>
                <?php foreach ($offers as $offer): ?>
                    <tr>
                        <td>
                            <?php if (!empty($offer['image'])): ?>
                                <img class="admin-menu-thumb" src="../<?php echo htmlspecialchars($offer['image']); ?>" alt="<?php echo htmlspecialchars($offer['title']); ?>">
                            <?php endif; ?>
                            <strong><?php echo htmlspecialchars($offer['title']); ?></strong><br>
                            <span class="tag"><?php echo htmlspecialchars($offer['discount']); ?></span><br>
                            <?php echo htmlspecialchars($offer['description']); ?>
                        </td>
                        <td><?php echo money($offer['price'] ?? 0); ?></td>
                        <td><span class="status"><?php echo !empty($offer['active']) ? 'Active' : 'Hidden'; ?></span></td>
                        <td><?php echo htmlspecialchars($offer['valid_until'] ?: 'No expiry'); ?></td>
                        <td class="actions">
                            <a class="btn ghost" href="?edit=<?php echo (int)$offer['id']; ?>">Edit</a>
                            <form method="post">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo (int)$offer['id']; ?>">
                                <button class="secondary" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>
</section>
<?php admin_footer(); ?>
