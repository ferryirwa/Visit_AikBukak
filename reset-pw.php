<?php
require __DIR__ . '/config/db.php';

$username = 'admin';
$newPassword = 'password';  // ganti sesuai keinginan
$hash = password_hash($newPassword, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("UPDATE admins SET password=? WHERE username=?");
$stmt->execute([$hash, $username]);

echo "Password untuk user <b>$username</b> sudah direset ke: <b>$newPassword</b>";