<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['admin_id'])) {
    header('Location: /visit-aikbukak/admin/login.php');
    exit;
}
require_once __DIR__ . '/../config/db.php';
$stmt = $pdo->prepare("SELECT password FROM admins WHERE id=?");
$stmt->execute([$_SESSION['admin_id']]);
$passwordHash = $stmt->fetchColumn();
if ($passwordHash === false || !isset($_SESSION['admin_auth_hash']) ||
    !hash_equals(hash('sha256', $passwordHash), $_SESSION['admin_auth_hash'])) {
    unset($_SESSION['admin_id'], $_SESSION['admin_auth_hash'], $_SESSION['admin_version']);
    header('Location: /visit-aikbukak/admin/login.php');
    exit;
}
