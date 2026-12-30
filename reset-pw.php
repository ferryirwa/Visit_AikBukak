<?php
// Run from the command line. Read the new password from standard input.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

if (!isset($argv[1]) || !preg_match('/^[a-zA-Z0-9_.-]{1,50}$/D', $argv[1])) {
    fwrite(STDERR, "Usage: php reset-pw.php <username> (password on stdin)\n");
    exit(1);
}

$password = rtrim((string) fgets(STDIN), "\r\n");
if (strlen($password) < 12 || strlen($password) > 72 || strpos($password, "\0") !== false) {
    fwrite(STDERR, "Password must contain 12–72 bytes and no NUL bytes.\n");
    exit(1);
}

require __DIR__ . '/config/db.php';
$stmt = $pdo->prepare("INSERT INTO admins (username, password, nama_lengkap)
    VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE password = VALUES(password)");
$stmt->execute([$argv[1], password_hash($password, PASSWORD_DEFAULT), $argv[1]]);
fwrite(STDOUT, "Admin account created or updated.\n");
