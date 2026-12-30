<?php
require_once __DIR__ . '/image_upload.php';
if (session_status() === PHP_SESSION_NONE) session_start();

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_check(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf'] ?? '';
        if (!is_string($token) || !$token || !hash_equals($_SESSION['csrf'] ?? '', $token)) {
            http_response_code(403);
            die('Invalid CSRF token. Please go back and try again.');
        }
    }
}

function e(string $v): string {
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

function clean(string $v): string {
    return trim(strip_tags($v));
}

function admin_action_button(string $action, int $id, string $label): string {
    return '<form method="post" style="display:inline"'
        . ($action === 'hapus' ? ' onsubmit="return confirm(\'Hapus data ini?\')"' : '')
        . '>' . csrf_field()
        . '<button type="submit" class="' . ($action === 'hapus' ? 'btn-danger-sm' : 'btn-aik') . '"'
        . ' name="' . e($action) . '" value="' . $id . '">' . e($label) . '</button></form>';
}
