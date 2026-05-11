<?php
require_once 'includes/app.php';

header('Content-Type: application/json');

function chat_json($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

$mode = $_GET['mode'] ?? 'list';
$role = $_GET['role'] ?? 'user';

if ($role === 'admin') {
    if (!is_admin_logged_in()) {
        chat_json(['ok' => false, 'error' => 'Unauthorized'], 403);
    }
} else {
    if (!is_user_logged_in()) {
        chat_json(['ok' => false, 'error' => 'Unauthorized'], 403);
    }
}

if ($mode === 'threads') {
    if ($role !== 'admin') {
        chat_json(['ok' => false, 'error' => 'Admin only'], 403);
    }

    $threads = [];
    foreach (load_data('chat') as $message) {
        $userId = (int)$message['user_id'];
        if (!isset($threads[$userId])) {
            $threads[$userId] = [
                'user_id' => $userId,
                'user_name' => $message['user_name'] ?? chat_user_name($userId),
                'last_message' => $message['message'],
                'last_sender' => $message['sender'],
                'last_time' => $message['created_at'],
            ];
        } else {
            $threads[$userId]['last_message'] = $message['message'];
            $threads[$userId]['last_sender'] = $message['sender'];
            $threads[$userId]['last_time'] = $message['created_at'];
        }
    }

    chat_json(['ok' => true, 'threads' => array_values($threads)]);
}

$userId = $role === 'admin' ? (int)($_GET['user_id'] ?? $_POST['user_id'] ?? 0) : (int)$_SESSION['user']['id'];
if (!$userId) {
    chat_json(['ok' => false, 'error' => 'Customer not selected'], 422);
}

if ($mode === 'send') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        chat_json(['ok' => false, 'error' => 'Invalid request'], 405);
    }

    $text = trim($_POST['message'] ?? '');
    $language = $_POST['language'] ?? 'en';
    $language = in_array($language, ['en', 'ta', 'si'], true) ? $language : 'en';
    if ($text === '') {
        chat_json(['ok' => false, 'error' => 'Message required'], 422);
    }

    $chat = load_data('chat');
    $chat[] = [
        'id' => next_id($chat),
        'user_id' => $userId,
        'user_name' => chat_user_name($userId),
        'sender' => $role === 'admin' ? 'admin' : 'customer',
        'message' => function_exists('mb_substr') ? mb_substr($text, 0, 600) : substr($text, 0, 600),
        'language' => $language,
        'created_at' => date('Y-m-d H:i:s'),
    ];
    if ($role !== 'admin') {
        $chat[] = [
            'id' => next_id($chat),
            'user_id' => $userId,
            'user_name' => chat_user_name($userId),
            'sender' => 'admin',
            'message' => auto_chat_reply($text, $language, $userId),
            'language' => $language,
            'created_at' => date('Y-m-d H:i:s'),
            'auto' => true,
        ];
    }
    save_data('chat', $chat);
    if ($role === 'admin') {
        add_notification('user', $userId, 'New admin reply', 'Admin replied to your live chat.', 'dashboard.php');
    } else {
        add_notification('admin', 0, 'New live chat message', chat_user_name($userId) . ' sent a message.', 'chat.php?user_id=' . $userId);
        add_notification('user', $userId, 'Auto reply received', '23 Cafe replied to your live chat.', 'dashboard.php');
    }
    chat_json(['ok' => true]);
}

$messages = array_values(array_filter(load_data('chat'), fn($message) => (int)$message['user_id'] === $userId));
chat_json(['ok' => true, 'messages' => $messages, 'user_name' => chat_user_name($userId)]);
?>
