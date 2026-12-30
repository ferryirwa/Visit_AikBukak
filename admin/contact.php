<?php
require __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/security.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['baca'])) {
    csrf_check();
    $pdo->prepare("UPDATE contacts SET dibaca=1 WHERE id=?")->execute([(int)$_POST['baca']]);
    header('Location: contact.php'); exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {
    csrf_check();
    $pdo->prepare("DELETE FROM contacts WHERE id=?")->execute([(int)$_POST['hapus']]);
    header('Location: contact.php'); exit;
}
require_once __DIR__ . '/../includes/admin_pagination.php';
[$rows, $pagination] = admin_paginate($pdo, "SELECT * FROM contacts ORDER BY dibaca ASC, id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<link rel="icon" href="../favicon.ico" sizes="any">
<link rel="icon" type="image/svg+xml" href="../assets/img/visit-aikbukak-logo.svg">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Messages — Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-wrap">
  <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>
  <main class="admin-main">
    <div class="admin-head">
      <div><h2>Messages</h2><div class="sub">Contact form submissions.</div></div>
    </div>
    <div class="panel">
      <h4>Inbox</h4>
      <?php if (!$rows): ?><p style="color:#6b6b6b;font-size:0.9rem;">No messages yet.</p><?php endif; ?>
      <table class="table-aik">
        <thead><tr><th>Status</th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
          <tr style="<?= $r['dibaca'] ? '' : 'background:#fff8e8;font-weight:600;' ?>">
            <td><?= $r['dibaca'] ? '<span style="color:#6b6b6b;font-size:0.75rem;">read</span>' : '<span style="color:#d9a441;font-size:0.75rem;">NEW</span>' ?></td>
            <td><?= e($r['nama']) ?></td>
            <td><?= e($r['email']) ?></td>
            <td><?= e($r['subjek']) ?></td>
            <td style="max-width:300px;"><?= nl2br(e($r['pesan'])) ?></td>
            <td><?= date('M d, Y', strtotime($r['created_at'])) ?></td>
            <td>
              <?php if (!$r['dibaca']): ?>
                <?= admin_action_button('baca', (int)$r['id'], 'Mark read') ?>
              <?php endif; ?>
              <?= admin_action_button('hapus', (int)$r['id'], 'Hapus') ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php admin_page_links($pagination); ?>
  </main>
</div>
</body>
</html>