<?php
$sessionDir = __DIR__ . '/../data/sessions';
if (!is_dir($sessionDir)) {
    mkdir($sessionDir, 0777, true);
}
session_save_path($sessionDir);
session_start();

define('SITE_NAME', '23 Cafe');
define('DATA_DIR', __DIR__ . '/../data');

function data_file($name) {
    return DATA_DIR . '/' . $name . '.json';
}

function default_data($name) {
    $defaults = [
        'menu' => [
            ['id' => 1, 'name' => 'Chicken Kottu', 'category' => 'Meals', 'price' => 950, 'tag' => 'Best Seller', 'description' => 'Hot griddle chopped roti with chicken, egg, and cafe spices.'],
            ['id' => 2, 'name' => 'Cheese Pasta', 'category' => 'Meals', 'price' => 1200, 'tag' => 'Creamy', 'description' => 'Rich cheese sauce, herbs, and vegetables.'],
            ['id' => 3, 'name' => 'Club Sandwich', 'category' => 'Snacks', 'price' => 850, 'tag' => 'Fresh', 'description' => 'Triple-layer toast with chicken, egg, salad, and fries.'],
            ['id' => 4, 'name' => 'Crispy Fries', 'category' => 'Snacks', 'price' => 550, 'tag' => 'Share', 'description' => 'Golden fries with house dip.'],
            ['id' => 5, 'name' => 'Iced Coffee', 'category' => 'Drinks', 'price' => 650, 'tag' => 'Cold', 'description' => 'Chilled coffee with milk and a smooth finish.'],
            ['id' => 6, 'name' => 'Mojito Lime', 'category' => 'Drinks', 'price' => 600, 'tag' => 'Cool', 'description' => 'Lime, mint, soda, and crushed ice.'],
            ['id' => 7, 'name' => 'Chocolate Waffle', 'category' => 'Desserts', 'price' => 900, 'tag' => 'Sweet', 'description' => 'Warm waffle with chocolate drizzle and ice cream.'],
            ['id' => 8, 'name' => 'Brownie Sundae', 'category' => 'Desserts', 'price' => 780, 'tag' => 'New', 'description' => 'Fudgy brownie, vanilla ice cream, and nuts.'],
        ],
        'users' => [
            ['id' => 1, 'name' => 'Demo User', 'email' => 'user@23cafe.test', 'password' => password_hash('user123', PASSWORD_DEFAULT), 'phone' => '0771234567', 'address' => 'Colombo'],
        ],
        'orders' => [],
        'messages' => [],
        'notifications' => [],
        'offers' => [],
        'settings' => [
            'phone' => '077 232 3232',
            'email' => 'hello@23cafe.lk',
            'address' => 'Main Street, Colombo',
            'hours' => '10:00 AM - 11:00 PM',
            'admin_email' => 'admin@23cafe.test',
            'admin_password' => password_hash('admin123', PASSWORD_DEFAULT),
        ],
    ];
    return $defaults[$name] ?? [];
}

function load_data($name) {
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0777, true);
    }
    $file = data_file($name);
    if (!file_exists($file)) {
        save_data($name, default_data($name));
    }
    $content = file_get_contents($file);
    $data = json_decode($content, true);
    return is_array($data) ? $data : default_data($name);
}

function save_data($name, $data) {
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0777, true);
    }
    file_put_contents(data_file($name), json_encode($data, JSON_PRETTY_PRINT));
}

function next_id($items) {
    $ids = array_column($items, 'id');
    return $ids ? max($ids) + 1 : 1;
}

function money($amount) {
    return 'Rs. ' . number_format((float)$amount, 0);
}

function redirect_to($path) {
    header('Location: ' . $path);
    exit;
}

function is_user_logged_in() {
    return isset($_SESSION['user']);
}

function is_admin_logged_in() {
    return isset($_SESSION['admin']);
}

function require_user() {
    if (!is_user_logged_in()) {
        redirect_to('login.php');
    }
}

function require_admin() {
    if (!is_admin_logged_in()) {
        redirect_to('login.php');
    }
}

function flash($message = null) {
    if ($message !== null) {
        $_SESSION['flash'] = $message;
        return;
    }
    if (!empty($_SESSION['flash'])) {
        $msg = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return '<div class="flash">' . htmlspecialchars($msg) . '</div>';
    }
    return '';
}

function current_user_record() {
    if (!is_user_logged_in()) {
        return null;
    }
    foreach (load_data('users') as $user) {
        if ($user['id'] == $_SESSION['user']['id']) {
            return $user;
        }
    }
    return $_SESSION['user'];
}

function chat_user_name($userId) {
    foreach (load_data('users') as $user) {
        if ((int)$user['id'] === (int)$userId) {
            return $user['name'];
        }
    }
    return 'Customer #' . (int)$userId;
}

function add_notification($role, $userId, $title, $message, $link = '') {
    $notifications = load_data('notifications');
    $notifications[] = [
        'id' => next_id($notifications),
        'role' => $role,
        'user_id' => (int)$userId,
        'title' => $title,
        'message' => $message,
        'link' => $link,
        'read' => false,
        'created_at' => date('Y-m-d H:i:s'),
    ];
    save_data('notifications', $notifications);
}

function active_offers() {
    $today = date('Y-m-d');
    $offers = load_data('offers');
    $offers = array_filter($offers, function ($offer) use ($today) {
        if (empty($offer['active'])) {
            return false;
        }
        $validUntil = trim($offer['valid_until'] ?? '');
        return $validUntil === '' || $validUntil >= $today;
    });
    usort($offers, fn($a, $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));
    return array_values($offers);
}

function auto_chat_reply($message, $language = 'en', $userId = 0) {
    $text = strtolower($message);
    $language = in_array($language, ['en', 'ta', 'si'], true) ? $language : 'en';
    $settings = load_data('settings');
    $menu = load_data('menu');

    $say = function ($en, $ta, $si) use ($language) {
        return ['en' => $en, 'ta' => $ta, 'si' => $si][$language];
    };

    foreach ($menu as $item) {
        $name = strtolower($item['name']);
        if ($name && strpos($text, $name) !== false) {
            return $say(
                $item['name'] . ' is available for ' . money($item['price']) . '. ' . ($item['description'] ?? '') . ' You can add it from the Menu page.',
                $item['name'] . ' available irukku. Price ' . money($item['price']) . '. ' . ($item['description'] ?? '') . ' Menu page-la add pannalaam.',
                $item['name'] . ' available. Price ' . money($item['price']) . '. ' . ($item['description'] ?? '') . ' Menu page එකෙන් add කරන්න පුළුවන්.'
            );
        }
    }

    if (preg_match('/#?\s*(\d+)/', $text, $match) && (strpos($text, 'order') !== false || strpos($text, 'status') !== false)) {
        foreach (load_data('orders') as $order) {
            if ((int)$order['id'] === (int)$match[1] && (!$userId || (int)$order['user_id'] === (int)$userId)) {
                return $say(
                    'Order #' . $order['id'] . ' is currently ' . $order['status'] . '. Total: ' . money($order['total']) . '.',
                    'Order #' . $order['id'] . ' ippo ' . $order['status'] . ' status-la irukku. Total: ' . money($order['total']) . '.',
                    'Order #' . $order['id'] . ' දැන් ' . $order['status'] . ' status එකේ තියෙනවා. Total: ' . money($order['total']) . '.'
                );
            }
        }
    }

    $responses = [
        'greeting' => [
            'en' => 'Hello! Welcome to 23 Cafe. How can we help you today?',
            'ta' => 'Vanakkam! 23 Cafe-ku welcome. Ungalukku epdi help pannalaam?',
            'si' => 'Ayubowan! 23 Cafe වෙත සාදරයෙන් පිළිගනිමු. ඔබට කොහොමද උදව් කරන්න ඕන?',
        ],
        'order' => [
            'en' => 'Thanks for messaging 23 Cafe. You can check your order status in My Panel. If your order is urgent, our admin will review it shortly.',
            'ta' => '23 Cafe-kku message pannathukku thanks. Unga order status-a My Panel-la check pannalaam. Urgent-na admin seekiram paarthu reply pannuvanga.',
            'si' => '23 Cafe වෙත පණිවිඩයක් යැවූවාට ස්තූතියි. ඔබගේ order status My Panel තුළ බලන්න පුළුවන්. හදිසි නම් admin ඉක්මනින් බලලා reply කරයි.',
        ],
        'delivery' => [
            'en' => 'Delivery is available for selected areas from ' . ($settings['address'] ?? 'our cafe') . '. Please send your location and phone number, and admin will confirm delivery.',
            'ta' => ($settings['address'] ?? 'Cafe') . ' irundhu selected areas-ku delivery irukku. Unga location and phone number anuppunga, admin confirm pannuvanga.',
            'si' => ($settings['address'] ?? 'Cafe') . ' සිට selected areas වලට delivery තියෙනවා. Location සහ phone number එවන්න, admin confirm කරයි.',
        ],
        'hours' => [
            'en' => '23 Cafe hours: ' . ($settings['hours'] ?? 'please check Contact page') . '.',
            'ta' => '23 Cafe hours: ' . ($settings['hours'] ?? 'Contact page-la paarunga') . '.',
            'si' => '23 Cafe hours: ' . ($settings['hours'] ?? 'Contact page එක බලන්න') . '.',
        ],
        'menu' => [
            'en' => 'Popular items include ' . implode(', ', array_slice(array_column($menu, 'name'), 0, 4)) . '. You can view all items on the Menu page.',
            'ta' => 'Popular items: ' . implode(', ', array_slice(array_column($menu, 'name'), 0, 4)) . '. Ella items-um Menu page-la irukku.',
            'si' => 'Popular items: ' . implode(', ', array_slice(array_column($menu, 'name'), 0, 4)) . '. සියලු items Menu page එකේ තියෙනවා.',
        ],
        'price' => [
            'en' => 'Prices are shown on the Menu page. Ask with an item name, like “Chicken Kottu price”, and I can answer from the menu.',
            'ta' => 'Prices Menu page-la irukku. “Chicken Kottu price” maadhiri item name kooda kelunga, menu data-la irundhu solluren.',
            'si' => 'Prices Menu page එකේ තියෙනවා. “Chicken Kottu price” වගේ item name එකත් එක්ක අහන්න, menu data එකෙන් කියන්නම්.',
        ],
        'payment' => [
            'en' => 'Payment details depend on pickup or delivery. Admin will confirm the available payment method for your order.',
            'ta' => 'Payment details pickup/delivery-ku depend aagum. Unga order-ku payment method admin confirm pannuvanga.',
            'si' => 'Payment details pickup හෝ delivery අනුව වෙනස් වේ. ඔබගේ order එකට payment method admin confirm කරයි.',
        ],
        'contact' => [
            'en' => 'Contact 23 Cafe: ' . ($settings['phone'] ?? '') . ' / ' . ($settings['email'] ?? '') . '. Address: ' . ($settings['address'] ?? '') . '.',
            'ta' => '23 Cafe contact: ' . ($settings['phone'] ?? '') . ' / ' . ($settings['email'] ?? '') . '. Address: ' . ($settings['address'] ?? '') . '.',
            'si' => '23 Cafe contact: ' . ($settings['phone'] ?? '') . ' / ' . ($settings['email'] ?? '') . '. Address: ' . ($settings['address'] ?? '') . '.',
        ],
        'default' => [
            'en' => 'Thanks for your message. Our admin will reply shortly. For faster help, please include your order number or contact number.',
            'ta' => 'Unga message-ku thanks. Admin seekiram reply pannuvanga. Fast help-ku order number illatti contact number anuppunga.',
            'si' => 'ඔබගේ පණිවිඩයට ස්තූතියි. Admin ඉක්මනින් reply කරයි. ඉක්මන් help සඳහා order number හෝ contact number එවන්න.',
        ],
    ];

    $rules = [
        [
            'words' => ['order', 'status', 'track'],
            'key' => 'order',
        ],
        [
            'words' => ['deliver', 'delivery', 'home'],
            'key' => 'delivery',
        ],
        [
            'words' => ['time', 'open', 'close', 'hours'],
            'key' => 'hours',
        ],
        [
            'words' => ['menu', 'food', 'item', 'available'],
            'key' => 'menu',
        ],
        [
            'words' => ['price', 'cost', 'rate'],
            'key' => 'price',
        ],
        [
            'words' => ['pay', 'payment', 'cash', 'card'],
            'key' => 'payment',
        ],
        [
            'words' => ['contact', 'call', 'phone'],
            'key' => 'contact',
        ],
        [
            'words' => ['hi', 'hello', 'hey'],
            'key' => 'greeting',
        ],
    ];

    foreach ($rules as $rule) {
        foreach ($rule['words'] as $word) {
            if (strpos($text, $word) !== false) {
                return $responses[$rule['key']][$language];
            }
        }
    }

    return $responses['default'][$language];
}

function cart_count() {
    return array_sum($_SESSION['cart'] ?? []) + array_sum($_SESSION['offer_cart'] ?? []);
}

function cart_items() {
    $cart = $_SESSION['cart'] ?? [];
    $menu = load_data('menu');
    $items = [];
    foreach ($cart as $id => $qty) {
        foreach ($menu as $item) {
            if ($item['id'] == $id) {
                $item['type'] = 'menu';
                $item['cart_key'] = 'menu_' . $item['id'];
                $item['qty'] = $qty;
                $item['line_total'] = $qty * $item['price'];
                $items[] = $item;
                break;
            }
        }
    }

    $offerCart = $_SESSION['offer_cart'] ?? [];
    $offers = load_data('offers');
    foreach ($offerCart as $id => $qty) {
        foreach ($offers as $offer) {
            if ((int)$offer['id'] === (int)$id) {
                $price = (float)($offer['price'] ?? 0);
                $items[] = [
                    'id' => 'offer-' . $offer['id'],
                    'type' => 'offer',
                    'cart_key' => 'offer_' . $offer['id'],
                    'name' => $offer['title'],
                    'category' => 'Offer',
                    'price' => $price,
                    'tag' => $offer['discount'] ?? 'Offer',
                    'description' => $offer['description'] ?? '',
                    'image' => $offer['image'] ?? '',
                    'qty' => $qty,
                    'line_total' => $qty * $price,
                ];
                break;
            }
        }
    }

    return $items;
}

function cart_total() {
    return array_sum(array_column(cart_items(), 'line_total'));
}

function menu_upload_dir() {
    return __DIR__ . '/../assets/uploads/menu';
}

function menu_upload_url($filename) {
    return 'assets/uploads/menu/' . basename($filename);
}

function save_menu_image($field, $current = '') {
    if (empty($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return $current;
    }

    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        flash('Image upload failed. Please try again.');
        return $current;
    }

    if ($_FILES[$field]['size'] > 3 * 1024 * 1024) {
        flash('Image too large. Please upload below 3MB.');
        return $current;
    }

    $info = @getimagesize($_FILES[$field]['tmp_name']);
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!$info || !isset($allowed[$info['mime']])) {
        flash('Only JPG, PNG, or WebP images are allowed.');
        return $current;
    }

    $dir = menu_upload_dir();
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $filename = 'menu-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $allowed[$info['mime']];
    $target = $dir . '/' . $filename;
    if (!move_uploaded_file($_FILES[$field]['tmp_name'], $target)) {
        flash('Image could not be saved.');
        return $current;
    }

    if ($current) {
        delete_menu_image($current);
    }

    return menu_upload_url($filename);
}

function delete_menu_image($path) {
    if (!$path) {
        return;
    }
    $file = menu_upload_dir() . '/' . basename($path);
    $realDir = realpath(menu_upload_dir());
    $realFile = realpath($file);
    if ($realDir && $realFile && strpos($realFile, $realDir) === 0 && is_file($realFile)) {
        unlink($realFile);
    }
}

function offer_upload_dir() {
    return __DIR__ . '/../assets/uploads/offers';
}

function offer_upload_url($filename) {
    return 'assets/uploads/offers/' . basename($filename);
}

function save_offer_image($field, $current = '') {
    if (empty($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return $current;
    }

    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        flash('Offer photo upload failed. Please try again.');
        return $current;
    }

    if ($_FILES[$field]['size'] > 3 * 1024 * 1024) {
        flash('Offer photo is too large. Please upload below 3MB.');
        return $current;
    }

    $info = @getimagesize($_FILES[$field]['tmp_name']);
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!$info || !isset($allowed[$info['mime']])) {
        flash('Only JPG, PNG, or WebP offer photos are allowed.');
        return $current;
    }

    $dir = offer_upload_dir();
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $filename = 'offer-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $allowed[$info['mime']];
    $target = $dir . '/' . $filename;
    if (!move_uploaded_file($_FILES[$field]['tmp_name'], $target)) {
        flash('Offer photo could not be saved.');
        return $current;
    }

    if ($current) {
        delete_offer_image($current);
    }

    return offer_upload_url($filename);
}

function delete_offer_image($path) {
    if (!$path) {
        return;
    }
    $file = offer_upload_dir() . '/' . basename($path);
    $realDir = realpath(offer_upload_dir());
    $realFile = realpath($file);
    if ($realDir && $realFile && strpos($realFile, $realDir) === 0 && is_file($realFile)) {
        unlink($realFile);
    }
}
?>
