<?php
require __DIR__ . '/../includes/auth.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
require_once __DIR__ . '/../includes/admin_activity.php';
echo json_encode(admin_activity($pdo));
