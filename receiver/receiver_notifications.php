<?php
session_start();
include '../db_connect.php';

if (!isset($_SESSION['receiver_id'])) {
  header("Location: receiver_login.php");
  exit();
}
$receiver_id = (int)$_SESSION['receiver_id'];

// Mark all as read
$conn->query("UPDATE notifications SET is_read=1 WHERE user_id=$receiver_id AND user_role='receiver'");

$list = [];
$stmt = $conn->prepare("SELECT id, message, is_read, created_at FROM notifications
                        WHERE user_id=? AND user_role='receiver'
                        ORDER BY created_at DESC");
$stmt->bind_param("i", $receiver_id);
$stmt->execute();
$res = $stmt->get_result();
while($row = $res->fetch_assoc()) $list[] = $row;
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Receiver Notifications</title>
  <link rel="stylesheet" href="../assets/ui.css">
  <style>
    .note{background:#fff;color:#333;padding:12px 14px;border-radius:10px;margin:10px 0;box-shadow:0 2px 10px rgba(0,0,0,0.08);}
    .time{font-size:12px;color:#777;margin-top:6px;}
  </style>
</head>
<body>
<a href="receiver_dashboard.php" class="back-home">⬅ Back</a>

<div class="card" style="max-width:700px;">
  <h2>🔔 Notifications</h2>

  <?php if(empty($list)): ?>
    <p style="text-align:center;color:#666;">No notifications yet.</p>
  <?php else: ?>
    <?php foreach($list as $n): ?>
      <div class="note">
        <div><?= htmlspecialchars($n['message']) ?></div>
        <div class="time"><?= htmlspecialchars($n['created_at']) ?></div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
</body>
</html>
