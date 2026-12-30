<?php
// Fields that can be translated in the admin panel.
function translatable_fields(): array {
    return [
        'hero_settings' => ['kicker', 'title', 'subtitle', 'btn_text'],
        'homepage_slides' => ['judul', 'subjudul'],
        'packages' => ['nama', 'deskripsi', 'durasi'],
        'gallery' => ['judul', 'deskripsi'],
        'articles' => ['judul', 'konten'],
        'experiences' => ['negara', 'cerita'],
        'guides' => ['peran', 'bahasa', 'bio'],
        'tripod' => ['nama', 'deskripsi'],
        'ratings' => ['komentar'],
    ];
}

function content_text(string $entity, array $row, string $field): string {
    global $pdo, $lang;
    static $translations = [];
    if (!isset($translations[$entity])) {
        $translations[$entity] = [];
        try {
            $stmt = $pdo->prepare("SELECT record_id, field_name, translated_text FROM content_translations WHERE entity=? AND lang=?");
            $stmt->execute([$entity, $lang]);
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $translation) {
                $translations[$entity][$translation['record_id']][$translation['field_name']] = $translation['translated_text'];
            }
        } catch (PDOException $e) {
            // Older installations can still display the original content before migration.
            if ($e->getCode() !== '42S02') throw $e;
        }
    }
    $value = $translations[$entity][$row['id']][$field] ?? '';
    return $value !== '' ? $value : ui((string)($row[$field] ?? ''));
}
