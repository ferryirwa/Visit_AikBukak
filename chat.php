<?php
$pageTitle = 'Chat CS — Visit Aikbukak';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/chat_helper.php';

$key = chat_session_key();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['pesan'] ?? ''))) {
    csrf_check();
    $stmt = $pdo->prepare("INSERT INTO chats (session_key,nama,pengirim,pesan) VALUES (?,?,'user',?)");
    $stmt->execute([$key, clean($_POST['nama'] ?? 'Guest'), clean($_POST['pesan'])]);
    $_SESSION['service_tools'] = true;
    header('Location: chat.php'); exit;
}

$stmt = $pdo->prepare("SELECT * FROM chats WHERE session_key=? ORDER BY id ASC");
$stmt->execute([$key]);
$messages = $stmt->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="section" style="padding-top:3.5rem;">
  <div class="container" style="max-width:760px;">
    <div class="section-label"><?= e(ui("Live Chat")) ?></div>
    <h2 class="section-title"><?= e(ui("Chat with support")) ?></h2>
    <p class="section-desc"><?= e(ui("Ask about packages, payments, or schedules. Our team replies here.")) ?></p>

    <div class="form-aik" style="padding:1.3rem;">
      <div class="live-chat public-chat" data-chat-feed="chat-updates.php" data-user-label="<?= e(ui('You')) ?>" style="max-height:420px;overflow-y:auto;padding:0.5rem 0.3rem;margin-bottom:1rem;display:flex;flex-direction:column;gap:0.6rem;">
        <?php if (!$messages): ?>
          <p data-chat-empty style="color:var(--muted);font-size:0.88rem;text-align:center;padding:1rem;"><?= e(ui("No messages yet. Start a conversation below.")) ?></p>
        <?php endif; ?>
        <?php foreach ($messages as $m): ?>
          <div data-message-id="<?= (int)$m['id'] ?>" style="display:flex;justify-content:<?= $m['pengirim']==='user' ? 'flex-end' : 'flex-start' ?>;">
            <div style="max-width:78%;padding:0.68rem 0.95rem;border-radius:14px;font-size:0.88rem;line-height:1.45;
              background:<?= $m['pengirim']==='user' ? '#1b5b8a' : '#eaf4fd' ?>;
              color:<?= $m['pengirim']==='user' ? '#fff' : '#0b2545' ?>;">
              <strong style="font-size:0.72rem;opacity:0.85;display:block;margin-bottom:0.2rem;">
                <?= $m['pengirim']==='user' ? ui('You') : 'CS Aikbukak' ?>
              </strong>
              <?= nl2br(e($m['pesan'])) ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <form method="post">
        <?= csrf_field() ?>
        <div class="row g-2">
          <div class="col-md-4">
            <input name="nama" class="form-control" placeholder="<?= e(ui('Your name (optional)')) ?>">
          </div>
          <div class="col-md-8 d-flex gap-2">
            <input name="pesan" class="form-control" placeholder="<?= e(ui('Type a message...')) ?>" required>
            <button class="btn-aik"><?= e(ui("Send")) ?></button>
          </div>
        </div>
      </form>
    </div>
  </div>
</section>
<script src="assets/js/chat-live.js" defer></script>
<style>
.public-chat .live-message { display:flex; }
.public-chat .live-message > div { max-width:78%; padding:.68rem .95rem; border-radius:14px; background:#eaf4fd; color:#0b2545; font-size:.88rem; white-space:pre-wrap; overflow-wrap:anywhere; }
.public-chat .live-message.from-user { justify-content:flex-end; }
.public-chat .live-message.from-user > div { background:#1b5b8a; color:white; }
.public-chat .live-message strong { display:block; font-size:.72rem; }
</style>
<?php require __DIR__ . '/includes/footer.php'; ?>
