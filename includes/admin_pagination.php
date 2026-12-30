<?php
function admin_paginate(PDO $pdo, string $sql, array $params = [], int $size = 20): array {
    $count = $pdo->prepare("SELECT COUNT(*) FROM ($sql) AS page_rows");
    $count->execute($params);
    $total = (int)$count->fetchColumn();
    $pages = max(1, (int)ceil($total / $size));
    $page = min($pages, max(1, (int)($_GET['page'] ?? 1)));
    $offset = ($page - 1) * $size;
    $stmt = $pdo->prepare("$sql LIMIT $size OFFSET $offset");
    $stmt->execute($params);
    return [$stmt->fetchAll(), ['page'=>$page, 'pages'=>$pages, 'total'=>$total]];
}
function admin_page_links(array $pagination): void {
    if ($pagination['pages'] <= 1) return;
    $url = static function (int $page): string {
        $query = $_GET;
        unset($query['edit'], $query['detail'], $query['saved'], $query['open']);
        $query['page'] = $page;
        return '?' . http_build_query($query);
    };
    echo '<nav class="admin-pagination" aria-label="Halaman daftar">';
    if ($pagination['page'] > 1) echo '<a href="' . e($url($pagination['page'] - 1)) . '">← Sebelumnya</a>';
    echo '<span>Halaman ' . $pagination['page'] . ' dari ' . $pagination['pages'] . ' · ' . $pagination['total'] . ' data</span>';
    if ($pagination['page'] < $pagination['pages']) echo '<a href="' . e($url($pagination['page'] + 1)) . '">Berikutnya →</a>';
    echo '</nav>';
}
