<?php
function editor_details(PDO $pdo, string $entity, int $id): array {
    try {
        $stmt = $pdo->prepare("SELECT details FROM editor_details WHERE entity=? AND record_id=?");
        $stmt->execute([$entity, $id]);
        $value = $stmt->fetchColumn();
        $data = $value ? json_decode($value, true) : [];
        return is_array($data) ? $data : [];
    } catch (PDOException $e) {
        if ($e->getCode() === '42S02') return [];
        throw $e;
    }
}
function save_editor_details(PDO $pdo, string $entity, int $id, array $data): void {
    $stmt = $pdo->prepare("INSERT INTO editor_details (entity,record_id,details) VALUES (?,?,?) ON DUPLICATE KEY UPDATE details=VALUES(details)");
    $stmt->execute([$entity, $id, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)]);
}
function editor_detail_text(array $data, string $field, string $lang): string {
    return (string)($data[$lang][$field] ?? '') !== '' ? (string)$data[$lang][$field] : (string)($data['id'][$field] ?? '');
}
function editor_fields(string $entity): array {
    return $entity === 'packages'
      ? ['meeting'=>'Titik kumpul', 'itinerary'=>'Rencana perjalanan', 'includes'=>'Termasuk', 'excludes'=>'Tidak termasuk', 'requirements'=>'Persyaratan', 'cancellation'=>'Ketentuan pembatalan']
      : ['summary'=>'Ringkasan', 'seo'=>'Deskripsi SEO', 'tags'=>'Tag / kata kunci'];
}
function read_editor_details(string $entity): array {
    $data = [];
    foreach (['id','en'] as $lang) foreach (editor_fields($entity) as $field=>$label) {
        $value = $_POST['details'][$lang][$field] ?? '';
        $data[$lang][$field] = is_string($value) ? trim($value) : '';
    }
    return $data;
}
