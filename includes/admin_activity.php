<?php
function admin_activity(PDO $pdo): array {
    $queries = [
        'bookings' => ["bookings", "status='baru'", "1=1"],
        'chats' => ["chats", "pengirim='user' AND dibaca=0", "pengirim='user'"],
        'contacts' => ["contacts", "dibaca=0", "1=1"],
    ];
    $result = [];
    foreach ($queries as $key => [$table, $unread, $all]) {
        $row = $pdo->query("SELECT COUNT(CASE WHEN $unread THEN 1 END) AS total, COALESCE(MAX(CASE WHEN $all THEN id END),0) AS last_id FROM $table")->fetch(PDO::FETCH_ASSOC);
        $result[$key] = ['count' => (int)$row['total'], 'last' => (int)$row['last_id']];
    }
    return $result;
}
