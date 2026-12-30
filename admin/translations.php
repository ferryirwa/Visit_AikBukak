<?php
require __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/security.php';
require __DIR__ . '/../includes/content_text.php';

$fields = translatable_fields();
$entities = [
    'hero_settings' => 'Hero beranda', 'homepage_slides' => 'Slide beranda',
    'packages' => 'Paket wisata', 'gallery' => 'Galeri', 'articles' => 'Artikel',
    'experiences' => 'Cerita', 'guides' => 'Pemandu', 'tripod' => 'Tautan eksternal',
    'ratings' => 'Ulasan',
];
$entity = $_GET['entity'] ?? 'packages';
if (!is_string($entity) || !isset($fields[$entity])) $entity = 'packages';
$id = (int)($_GET['id'] ?? 0);
$ready = true;
try {
    $pdo->query("SELECT 1 FROM content_translations LIMIT 1");
} catch (PDOException $e) {
    if ($e->getCode() !== '42S02') throw $e;
    $ready = false;
}
$records = $pdo->query("SELECT * FROM `$entity` ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$record = null;
foreach ($records as $item) {
    if ((int)$item['id'] === $id) $record = $item;
}
$saved = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if ($ready && $record) {
        $upsert = $pdo->prepare("INSERT INTO content_translations
            (entity, record_id, field_name, lang, translated_text) VALUES (?,?,?,?,?)
            ON DUPLICATE KEY UPDATE translated_text=VALUES(translated_text)");
        $delete = $pdo->prepare("DELETE FROM content_translations WHERE entity=? AND record_id=? AND field_name=? AND lang=?");
        $pdo->beginTransaction();
        try {
            foreach ($fields[$entity] as $field) {
                foreach (['id', 'en'] as $language) {
                    $value = $_POST['text'][$field][$language] ?? '';
                    if (!is_string($value) || strlen($value) > 200000) continue;
                    $value = trim($value);
                    if ($value === '') $delete->execute([$entity, $id, $field, $language]);
                    else $upsert->execute([$entity, $id, $field, $language, $value]);
                }
            }
            $pdo->commit();
            $saved = true;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }
}
$values = [];
if ($ready && $record) {
    $stmt = $pdo->prepare("SELECT field_name, lang, translated_text FROM content_translations WHERE entity=? AND record_id=?");
    $stmt->execute([$entity, $id]);
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) $values[$row['field_name']][$row['lang']] = $row['translated_text'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
<link rel="icon" href="../favicon.ico" sizes="any">
<link rel="icon" type="image/svg+xml" href="../assets/img/visit-aikbukak-logo.svg">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Terjemahan Konten — Visit Aikbukak</title>
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-wrap">
  <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>
  <main class="admin-main">
    <div class="admin-head"><div><h2>Terjemahan Konten</h2><div class="sub">Kelola teks Indonesia dan Inggris untuk konten situs.</div></div></div>
    <?php if (!$ready): ?>
      <div class="alert-ok">Jalankan migrasi tabel terjemahan sebelum menyimpan. Lihat README.md.</div>
    <?php endif; ?>
    <?php if ($saved): ?><div class="alert-ok">Terjemahan berhasil disimpan.</div><?php endif; ?>
    <div class="panel">
      <form method="get">
        <label>Jenis konten</label>
        <select name="entity" class="form-select" onchange="this.form.submit()">
          <?php foreach ($entities as $key => $label): ?>
            <option value="<?= e($key) ?>" <?= $entity === $key ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn-aik" type="submit">Pilih jenis</button>
      </form>
      <form method="get" style="margin-top:1rem">
        <input type="hidden" name="entity" value="<?= e($entity) ?>">
        <label>Data</label>
        <select name="id" class="form-select" required>
          <option value="">Pilih data</option>
          <?php foreach ($records as $item): ?>
            <option value="<?= (int)$item['id'] ?>" <?= $id === (int)$item['id'] ? 'selected' : '' ?>>
              <?= e((string)($item['nama'] ?? $item['judul'] ?? $item['title'] ?? $item['id'])) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <button class="btn-aik" type="submit">Buka</button>
      </form>
    </div>
    <?php if ($ready && $record): ?>
      <form method="post" class="panel">
        <?= csrf_field() ?>
        <p>Kolom kosong menggunakan teks asli. Nama orang dan kode pemesanan tetap sama.</p>
        <?php foreach ($fields[$entity] as $field): ?>
          <div style="margin-bottom:1.2rem">
            <h4><?= e($field) ?></h4>
            <p style="white-space:pre-wrap"><?= e((string)($record[$field] ?? '')) ?></p>
            <div class="form-grid">
              <?php foreach (['id' => 'Bahasa Indonesia', 'en' => 'English'] as $language => $label): ?>
                <div>
                  <label><?= e($label) ?></label>
                  <textarea class="form-control" name="text[<?= e($field) ?>][<?= e($language) ?>]" rows="3"><?= e($values[$field][$language] ?? '') ?></textarea>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
        <button class="btn-aik" type="submit">Simpan terjemahan</button>
      </form>
    <?php endif; ?>
  </main>
</div>
</body>
</html>
