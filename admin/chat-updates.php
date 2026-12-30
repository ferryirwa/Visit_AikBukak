<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/chat_feed.php';
$key = $_GET['key'] ?? '';
if (!is_string($key) || !preg_match('/^[a-zA-Z0-9-]{1,64}$/', $key)) {
    http_response_code(400); exit;
}
send_chat_feed($pdo, $key);
