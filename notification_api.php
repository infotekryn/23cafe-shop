<?php
require_once 'includes/app.php';

header('Content-Type: application/json');

function notify_json($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

$mode = $_GET['mode'] ?? $_POST['mode'] ?? 'list';
$requestedRole = $_GET['role'] ?? $_POST['role'] ?? '';
$role = '';

if ($requestedRole === 'admin' && is_admin_logged_in()) {
    $role = 'admin';
} elseif ($requestedRole === 'user' && is_user_logged_in()) {
    $role = 'user';
} elseif (is_admin_logged_in() && !is_user_logged_in()) {
    $role = 'admin';
} elseif (is_user_logged_in() && !is_admin_logged_in()) {
    $role = 'user';
}

$userId = $role === 'user' ? (int)$_SESSION['user']['id'] : 0;

if (!$role) {
    notify_json(['ok' => false, 'error' => 'Unauthorized'], 403);
}

$notifications = load_data('notifications');

if ($mode === 'read') {
    $ids = $_POST['ids'] ?? [];
    if (!is_array($ids)) {
        $ids = [$ids];
    }
    $ids = array_map('intval', $ids);
    foreach ($notifications as $i => $notification) {
        $belongsToAdmin = $role === 'admin' && $notification['role'] === 'admin';
        $belongsToUser = $role === 'user' && $notification['role'] === 'user' && (int)$notification['user_id'] === $userId;
        if (($belongsToAdmin || $belongsToUser) && in_array((int)$notification['id'], $ids, true)) {
            $notifications[$i]['read'] = true;
        }
    }
    save_data('notifications', $notifications);
    notify_json(['ok' => true]);
}

$mine = array_values(array_filter($notifications, function ($notification) use ($role, $userId) {
    if ($role === 'admin') {
        return $notification['role'] === 'admin';
    }
    return $notification['role'] === 'user' && (int)$notification['user_id'] === $userId;
}));

$mine = array_reverse($mine);
$unread = array_values(array_filter($mine, fn($notification) => empty($notification['read'])));

notify_json([
    'ok' => true,
    'count' => count($unread),
    'notifications' => array_slice($unread, 0, 8),
]);
?>
