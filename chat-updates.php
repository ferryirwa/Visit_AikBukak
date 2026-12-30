<?php
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/chat_helper.php';
require __DIR__ . '/includes/chat_feed.php';
if (empty($_SESSION['chat_key'])) { http_response_code(403); exit; }
send_chat_feed($pdo, $_SESSION['chat_key']);
