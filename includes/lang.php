<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$lang = in_array($_SESSION['lang'] ?? '', ['en', 'id'], true) ? $_SESSION['lang'] : 'en';
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'id'], true)) {
    $lang = $_GET['lang'];
    $_SESSION['lang'] = $lang;
}

function ui(string $english): string {
    global $lang;
    static $texts = null;
    if ($texts === null) $texts = require __DIR__ . '/ui_text.php';
    return $lang === 'id' ? ($texts[$english] ?? $english) : $english;
}

function language_url(string $language): string {
    $query = $_GET;
    $query['lang'] = $language;
    return '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986);
}

function t(string $key): string {
    $keys = ['book_this' => 'Book This Trip'];
    return ui($keys[$key] ?? $key);
}

function booking_status(string $status): string {
    $labels = ['baru' => 'Booked', 'diproses' => 'Processing', 'selesai' => 'Completed', 'batal' => 'Cancelled'];
    return isset($labels[$status]) ? ui($labels[$status]) : $status;
}

function ui_date(string $date): string {
    global $lang;
    $timestamp = strtotime($date);
    if ($timestamp === false) return $date;
    if ($lang !== 'id') return date('M d, Y', $timestamp);
    $months = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    return date('d', $timestamp) . ' ' . $months[(int)date('n', $timestamp)] . ' ' . date('Y', $timestamp);
}
