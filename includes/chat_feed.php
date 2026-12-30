<?php
function send_chat_feed(PDO $pdo, string $key): void {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    $after = max(0, (int)($_GET['after'] ?? 0));
    if (session_status() === PHP_SESSION_ACTIVE) session_write_close();
    $stmt = $pdo->prepare("SELECT id,nama,pengirim,pesan,created_at FROM chats WHERE session_key=? AND id>? ORDER BY id ASC LIMIT 100");
    $stmt->execute([$key, $after]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC), JSON_INVALID_UTF8_SUBSTITUTE);
}
