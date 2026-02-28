<?php
session_start();
include '../session_timeout.php';
include '../db_connect.php';

/* ✅ MASK PHONE FUNCTION */
function maskPhone($phone) {
    if (!$phone) return '';
    $len = strlen($phone);
    if ($len <= 4) return str_repeat('*', $len);
    return substr($phone, 0, 2) . str_repeat('*', $len - 4) . substr($phone, -2);
}

/* AUTH CHECK */
if (!isset($_SESSION['receiver_id'])) {
    header("Location: receiver_login.php");
    exit();
}

$receiver_id = (int) $_SESSION['receiver_id'];
$receiver_name = $_SESSION['receiver_name'] ?? 'Receiver';

/* ✅ UNREAD NOTIFICATION COUNT (ADDED) */
$unreadCount = 0;
$cStmt = $conn->prepare("SELECT COUNT(*) AS c FROM notifications WHERE user_id=? AND user_role='receiver' AND is_read=0");
$cStmt->bind_param("i", $receiver_id);
$cStmt->execute();
$unreadCount = (int)$cStmt->get_result()->fetch_assoc()['c'];
$cStmt->close();

/* LOGOUT */
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: ../index.php");
    exit();
}

/* SEND REQUEST */
$sendMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_request'], $_POST['donor_id'])) {
    $donor_id = (int) $_POST['donor_id'];

    $check = $conn->prepare("SELECT id FROM requests WHERE receiver_id=? AND donor_id=?");
    $check->bind_param("ii", $receiver_id, $donor_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $sendMsg = "You already sent a request to this donor.";
    } else {
        $ins = $conn->prepare(
            "INSERT INTO requests (receiver_id, donor_id, status, request_date) VALUES (?, ?, 'Pending', NOW())"
        );
        $ins->bind_param("ii", $receiver_id, $donor_id);

        if ($ins->execute()) {

            /* ✅ NOTIFICATION TO DONOR (ADDED) */
            $noteMsg = "🔔 New request from " . $receiver_name . " (Pending).";

            $n = $conn->prepare("INSERT INTO notifications (user_id, user_role, message, is_read, created_at)
                                 VALUES (?, 'donor', ?, 0, NOW())");
            $n->bind_param("is", $donor_id, $noteMsg);
            $n->execute();
            $n->close();

            $sendMsg = "✅ Request sent successfully.";
        } else {
            $sendMsg = "❌ Error sending request.";
        }
        $ins->close();
    }
    $check->close();
}

/* FILTER DATA */
$cities = [];
$bloods = [];

$res = $conn->query("SELECT DISTINCT city FROM donors ORDER BY city");
while ($row = $res->fetch_assoc()) $cities[] = $row['city'];

$res = $conn->query("SELECT DISTINCT blood_group FROM donors ORDER BY blood_group");
while ($row = $res->fetch_assoc()) $bloods[] = $row['blood_group'];

/* SEARCH DONORS */
$donors = [];
if (isset($_GET['city'], $_GET['blood_group'])) {
    $stmt = $conn->prepare(
        "SELECT id, name, email, phone, city, blood_group 
         FROM donors 
         WHERE city=? AND blood_group=? AND status='Available'"
    );
    $stmt->bind_param("ss", $_GET['city'], $_GET['blood_group']);
    $stmt->execute();
    $donors = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

/* FETCH REQUESTS */
$requests = [];
$stmt = $conn->prepare(
    "SELECT r.id, r.status, r.request_date,
            d.name AS donor_name, d.email, d.phone, d.city, d.blood_group
     FROM requests r
     JOIN donors d ON r.donor_id=d.id
     WHERE r.receiver_id=?
     ORDER BY r.request_date DESC"
);
$stmt->bind_param("i", $receiver_id);
$stmt->execute();
$requests = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Receiver Dashboard</title>
<style>
  body{font-family:Arial;background:#333;color:#fff;margin:0}

  header{display:flex;justify-content:space-between;align-items:center;padding:18px;background:#fff;color:#333}

  .btn{
    background:#b30000;color:#fff;padding:8px 15px;border-radius:6px;
    text-decoration:none;font-weight:700;display:inline-block
  }
  .btn:hover{background:#800000}

  .container{padding:40px;max-width:1100px;margin:auto}

  /* ✅ Table look + center alignment */
  table{
    width:100%;
    background:#fff;
    color:#333;
    border-collapse:collapse;
    border-radius:10px;
    overflow:hidden;
    margin-top:18px;
  }
  th,td{
    padding:14px 12px;
    border-bottom:1px solid #eee;
    text-align:center;
    vertical-align:middle;
  }
  th{background:#ff6b4a;color:#fff;font-weight:800}

  /* ✅ Optional: keep Name/Email left */
  td:nth-child(1), th:nth-child(1),
  td:nth-child(2), th:nth-child(2){
    text-align:left;
  }

  .badge{padding:6px 10px;border-radius:999px;font-weight:800;font-size:13px;display:inline-block}
  .badge.pending{background:#ffe0a3;color:#8a5a00}
  .badge.accepted{background:#c9f7d5;color:#0b6b2f}
  .badge.declined{background:#ffd0d0;color:#9b1c1c}

  /* ✅ Search bar good view */
  .search-box{display:flex;justify-content:center;margin:25px 0 35px}
  .search-box form{
    display:flex;
    gap:14px;
    align-items:center;
    background:#222;
    padding:14px 16px;
    border-radius:12px;
  }
  .search-box select{
    padding:10px 14px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:14px;
    min-width:180px;
  }
  .search-box button{
    background:#ff6b4a;
    color:#fff;
    padding:10px 18px;
    border:none;
    border-radius:8px;
    font-weight:800;
    cursor:pointer;
  }
  .search-box button:hover{background:#ff4e27}

  /* ✅ Send request button same like header buttons */
  .btn-send{
    background:#b30000;
    color:#fff;
    padding:8px 15px;
    border:none;
    border-radius:6px;
    font-weight:800;
    cursor:pointer;
  }
  .btn-send:hover{background:#800000}

  h1{margin-top:35px}
</style>
</head>
<body>

<header>
  <b>Welcome, <?= htmlspecialchars($receiver_name) ?></b>
  <div>
    <a class="btn" href="../index.php">🏠 Home</a>
    <a class="btn" href="receiver_history.php">📜 History</a>
    <a class="btn" href="receiver_notifications.php">🔔 Notifications (<?= $unreadCount ?>)</a>
    <a class="btn" href="?logout=1">Logout</a>
  </div>
</header>

<?php if(!empty($sendMsg)): ?>
  <p style="text-align:center; font-weight:800; margin-top:15px;">
    <?= htmlspecialchars($sendMsg) ?>
  </p>
<?php endif; ?>

<!-- ✅ Search bar with icons -->
<div class="search-box">
  <form method="get" action="">
    <span style="font-weight:800;color:#fff;">🩸</span>
    <select name="blood_group" required>
      <option value="">Blood Group</option>
      <?php foreach ($bloods as $b): ?>
        <option value="<?= htmlspecialchars($b) ?>"><?= htmlspecialchars($b) ?></option>
      <?php endforeach; ?>
    </select>

    <span style="font-weight:800;color:#fff;">📍</span>
    <select name="city" required>
      <option value="">City</option>
      <?php foreach ($cities as $c): ?>
        <option value="<?= htmlspecialchars($c) ?>"><?= htmlspecialchars($c) ?></option>
      <?php endforeach; ?>
    </select>

    <button type="submit">Search</button>
  </form>
</div>

<?php if(!empty($donors)): ?>
<table>
<tr><th>Name</th><th>Email</th><th>Phone</th><th>Action</th></tr>
<?php foreach($donors as $d): ?>
<tr>
  <td><?= htmlspecialchars($d['name']) ?></td>
  <td><?= htmlspecialchars($d['email']) ?></td>
  <td><?= maskPhone($d['phone']) ?></td>
  <td>
    <form method="post" style="margin:0;">
      <input type="hidden" name="donor_id" value="<?= (int)$d['id'] ?>">
      <button class="btn-send" name="send_request" type="submit"
        onclick="return confirm('Send request to this donor?')">Send Request</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>

<h1>Your Requests</h1>

<table>
<tr>
  <th>Donor</th><th>Email</th><th>Phone</th><th>Status</th><th>Date</th><th>Timeline</th>
</tr>

<?php foreach($requests as $r):
$st = strtolower($r['status']);
?>
<tr>
  <td><?= htmlspecialchars($r['donor_name']) ?></td>
  <td><?= htmlspecialchars($r['email']) ?></td>
  <td>
    <?php if($r['status']=='Accepted'): ?>
      <?= htmlspecialchars($r['phone']) ?> 📞 💬
    <?php else: ?>
      <?= maskPhone($r['phone']) ?>
    <?php endif; ?>
  </td>
  <td><span class="badge <?= $st ?>"><?= htmlspecialchars($r['status']) ?></span></td>
  <td><?= htmlspecialchars($r['request_date']) ?></td>
  <td>
    🕒 Requested: <?= htmlspecialchars($r['request_date']) ?><br>
    📌 Status: <?= htmlspecialchars($r['status']) ?>
  </td>
</tr>
<?php endforeach; ?>
</table>

</body>
</html>
