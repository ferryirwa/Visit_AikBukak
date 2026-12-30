<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function chat_session_key(): string {
    if (empty($_SESSION['chat_key'])) {
        $_SESSION['chat_key'] = 'CH-' . bin2hex(random_bytes(6));
    }
    return $_SESSION['chat_key'];
}

function generate_tracking_code(PDO $pdo): string {
    do {
        $code = 'Aik-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(16)));
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE tracking_code=?");
        $stmt->execute([$code]);
    } while ((int)$stmt->fetchColumn() > 0);
    return $code;
}
