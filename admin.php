<?php
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/auth.php';
requireLogin();
$user = currentUser($pdo);

if (empty($user['is_admin'])) {
    header("Location: wall.php");
    exit;
}

$stmt = $pdo->query("SELECT m.message, m.created_at, u.username AS receiver FROM messages m JOIN users u ON m.recipient_id = u.id ORDER BY m.created_at DESC");
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Confusion Wall</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body class="wall-page">

  <div class="cw-topbar">
    <div class="cw-top-inner">
      <div style="display:flex;align-items:center;">
        <img src="assets/logo.png" class="cw-logo" alt="">
        <span class="cw-title">Admin Dashboard</span>
      </div>
      <nav>
        <a href="wall.php">Wall</a>
        <a href="auth/logout.php">Logout</a>
      </nav>
    </div>
  </div>

  <div class="admin-grid">
    <?php foreach ($messages as $msg): ?>
      <div class="admin-note">
        <h4>To: <?= htmlspecialchars($msg['receiver']); ?></h4>
        <time><?= date('M d, Y - h:i A', strtotime($msg['created_at'])); ?></time>
        <p><?= nl2br(htmlspecialchars($msg['message'])); ?></p>
      </div>
    <?php endforeach; ?>
  </div>

</body>
</html>
