<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../config/db.php';
try {
    $sql = file_get_contents(__DIR__ . '/001_core_tables.sql');
    foreach (explode(';', $sql) as $statement) {
        if (trim($statement) !== '') {
            $pdo->exec($statement);
        }
    }

    $column = $pdo->query("SHOW COLUMNS FROM bookings LIKE 'tracking_code'")->fetch();
    if (!$column) {
        $pdo->exec("ALTER TABLE bookings ADD COLUMN tracking_code VARCHAR(64) NULL");
    }

    // Preserve existing tracking codes and fill only missing ones.
    $ids = $pdo->query("SELECT id FROM bookings WHERE tracking_code IS NULL OR tracking_code = ''")->fetchAll(PDO::FETCH_COLUMN);
    $update = $pdo->prepare("UPDATE bookings SET tracking_code = ? WHERE id = ? AND (tracking_code IS NULL OR tracking_code = '')");
    foreach ($ids as $id) {
        $update->execute(['Aik-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(16))), $id]);
    }

    $indexes = $pdo->query("SHOW INDEX FROM bookings WHERE Key_name = 'uq_bookings_tracking_code'")->fetchAll();
    if (!$indexes) {
        $pdo->exec("ALTER TABLE bookings ADD UNIQUE INDEX uq_bookings_tracking_code (tracking_code)");
    }
    $pdo->exec("ALTER TABLE bookings MODIFY tracking_code VARCHAR(64) NOT NULL");
    $pdo->exec(file_get_contents(__DIR__ . '/002_content_translations.sql'));
    $pdo->exec(file_get_contents(__DIR__ . '/003_editor_details.sql'));
    fwrite(STDOUT, "Migration completed.\n");
} catch (PDOException $e) {
    $driverCode = (int)($e->errorInfo[1] ?? 0);
    if (in_array($driverCode, [2006, 2013], true)) {
        fwrite(STDERR, "Migrasi berhenti karena koneksi MySQL terputus. Periksa mysql_error.log.\n");
        fwrite(STDERR, "Jangan ulangi migrasi sampai server stabil dan data dicadangkan.\n");
    } else {
        fwrite(STDERR, "Migrasi gagal: " . $e->getMessage() . "\n");
    }
    fwrite(STDERR, "Sebagian perubahan skema mungkin sudah diterapkan.\n");
    exit(1);
}
