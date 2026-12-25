<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../includes/security.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['session_key'])) {
    csrf_check();
    $key = clean($_POST['session_key']);
    if (!empty(trim($_POST['pesan'] ?? ''))) {
        $pdo->prepare("INSERT INTO chats (session_key,nama,pengirim,pesan,dibaca) VALUES (?,?,'admin',?,1)")
            ->execute([$key, 'CS Admin', clean($_POST['pesan'])]);
    }
    header('Location: chats.php?open=' . urlencode($key)); exit;
}

if (isset($_GET['baca'])) {
    $pdo->prepare("UPDATE chats SET dibaca=1 WHERE session_key=? AND pengirim='user'")
        ->execute([$_GET['baca']]);
    header('Location: chats.php?open=' . urlencode($_GET['baca'])); exit;
}

$sessions = $pdo->query("SELECT session_key, MAX(id) AS last_id, COUNT(*) AS total,
    SUM(CASE WHEN dibaca=0 AND pengirim='user' THEN 1 ELSE 0 END) AS unread
    FROM chats GROUP BY session_key ORDER BY last_id DESC")->fetchAll();

$active = $_GET['open'] ?? ($sessions[0]['session_key'] ?? '');
$messages = [];
if ($active) {
    $stmt = $pdo->prepare("SELECT * FROM chats WHERE session_key=? ORDER BY id ASC");
    $stmt->execute([$active]);
    $messages = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Chat CS — Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-wrap">
  <aside class="admin-side">
    <div class="brand">Visit <span>Aikbukak</span></div>
    <nav>
      <a href="index.php">Dashboard</a>
      <a href="hero.php">Hero & Banner</a>
      <a href="slides.php">Kartu Melayang</a>
      <a href="packages.php">Packages</a>
      <a href="guides.php">Guides</a>
      <a href="gallery.php">Gallery</a>
      <a href="articles.php">Articles</a>
      <a href="experiences.php">Experiences</a>
      <a href="ratings.php">Ratings</a>
      <a href="tripod.php">Tripod & Google</a>
      <a href="contact.php">Messages</a>
      <a href="bookings.php">Bookings</a>
      <a href="chats.php" class="active">Chat CS</a>
    </nav>
    <a href="logout.php" class="logout">→ Logout</a>
  </aside>

  <main class="admin-main">
    <div class="admin-head">
      <div><h2>Chat CS / Admin</h2><div class="sub">Balas pesan wisatawan secara langsung.</div></div>
    </div>

    <div class="row g-3">
      <div class="col-lg-4">
        <div class="panel" style="padding:1rem;">
          <h4>Percakapan</h4>
          <?php if (!$sessions): ?><p style="color:var(--muted);font-size:0.88rem;">Belum ada chat.</p><?php endif; ?>
          <?php foreach ($sessions as $s): ?>
            <a href="?open=<?= urlencode($s['session_key']) ?>" style="display:flex;justify-content:space-between;align-items:center;padding:0.75rem 0.85rem;border-radius:10px;margin-bottom:0.4rem;text-decoration:none;background:<?= $active===$s['session_key'] ? '#eaf4fd' : '#f8fafd' ?>;color:#0b2545;font-size:0.86rem;border:1px solid <?= $active===$s['session_key'] ? '#b9dcf4' : 'transparent' ?>;">
              <span><strong><?= e($s['session_key']) ?></strong><br><small style="color:var(--muted);"><?= (int)$s['total'] ?> pesan</small></span>
              <?php if ($s['unread'] > 0): ?>
                <span style="background:#c0392b;color:#fff;border-radius:999px;padding:0.15rem 0.5rem;font-size:0.7rem;font-weight:700;"><?= (int)$s['unread'] ?></span>
              <?php endif; ?>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="col-lg-8">
        <div class="panel">
          <h4>Percakapan: <?= e($active ?: '—') ?></h4>
          <?php if (!$active): ?>
            <p style="color:var(--muted);">Pilih percakapan di kiri.</p>
          <?php else: ?>
            <div style="max-height:440px;overflow-y:auto;display:flex;flex-direction:column;gap:0.6rem;padding:0.5rem;margin-bottom:1rem;background:#f8fafd;border-radius:12px;">
              <?php foreach ($messages as $m): ?>
                <div style="display:flex;justify-content:<?= $m['pengirim']==='admin' ? 'flex-end' : 'flex-start' ?>;">
                  <div style="max-width:75%;padding:0.65rem 0.9rem;border-radius:13px;font-size:0.86rem;
                    background:<?= $m['pengirim']==='admin' ? '#1b5b8a' : '#ffffff' ?>;
                    color:<?= $m['pengirim']==='admin' ? '#fff' : '#0b2545' ?>;
                    border:1px solid <?= $m['pengirim']==='admin' ? 'transparent' : '#dbe3ee' ?>;">
                    <strong style="font-size:0.7rem;opacity:0.8;display:block;margin-bottom:0.15rem;">
                      <?= $m['pengirim']==='admin' ? 'Admin' : e($m['nama'] ?: 'User') ?>
                    </strong>
                    <?= nl2br(e($m['pesan'])) ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

            <form method="post" class="d-flex gap-2">
              <?= csrf_field() ?>
              <input type="hidden" name="session_key" value="<?= e($active) ?>">
              <input name="pesan" class="form-control" placeholder="Tulis balasan..." required>
              <button class="btn-aik">Balas</button>
            </form>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </main>
</div>
</body>
</html>