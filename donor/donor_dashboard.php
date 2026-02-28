<?php 
function maskPhone($phone) {
    if (!$phone) return '';
    $len = strlen($phone);
    if ($len <= 4) return str_repeat('*', $len);
    return substr($phone, 0, 2) . str_repeat('*', $len - 4) . substr($phone, -2);
}

session_start();
include '../session_timeout.php';
include '../db_connect.php';

/* LOGOUT */
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: donor_login.php");
    exit();
}

/* AUTH CHECK */
if (!isset($_SESSION['donor_id'])) {
    header("Location: donor_login.php");
    exit();
}

$donor_id = (int) $_SESSION['donor_id'];
$donor_name = $_SESSION['donor_name'] ?? 'Donor';
$msg = "";

/* ✅ Notification count (unread) - DONOR (ADDED/PLACED CORRECTLY) */
$unreadCount = 0;
$cStmt = $conn->prepare("SELECT COUNT(*) AS c FROM notifications WHERE user_id=? AND user_role='donor' AND is_read=0");
$cStmt->bind_param("i", $donor_id);
$cStmt->execute();
$unreadCount = (int)$cStmt->get_result()->fetch_assoc()['c'];
$cStmt->close();

/* AVAILABILITY TOGGLE */
if (isset($_POST['toggle_status'])) {
    $newStatus = $_POST['current_status'] === 'Available' ? 'Unavailable' : 'Available';
    $stmt = $conn->prepare("UPDATE donors SET status=? WHERE id=?");
    $stmt->bind_param("si", $newStatus, $donor_id);
    $stmt->execute();
    $stmt->close();
}

/* FETCH CURRENT STATUS */
$stmt = $conn->prepare("SELECT status FROM donors WHERE id=?");
$stmt->bind_param("i", $donor_id);
$stmt->execute();
$donor_status = $stmt->get_result()->fetch_assoc()['status'];
$stmt->close();

/* ACCEPT / DECLINE */
if (isset($_POST['request_id'], $_POST['new_status'])) {
    $rid = (int) $_POST['request_id'];
    $status = $_POST['new_status'] === 'Accepted' ? 'Accepted' : 'Declined';

    $stmt = $conn->prepare("UPDATE requests SET status=? WHERE id=? AND donor_id=?");
    $stmt->bind_param("sii", $status, $rid, $donor_id);

    if ($stmt->execute()) {

        /* ✅ NOTIFY RECEIVER (ADDED) */
        // Get receiver_id for this request
        $rStmt = $conn->prepare("SELECT receiver_id FROM requests WHERE id=? AND donor_id=?");
        $rStmt->bind_param("ii", $rid, $donor_id);
        $rStmt->execute();
        $rRow = $rStmt->get_result()->fetch_assoc();
        $rStmt->close();

        if ($rRow) {
            $receiver_id = (int)$rRow['receiver_id'];

            $noteMsg = ($status === 'Accepted')
                ? "✅ Your blood request was accepted by " . $donor_name . "."
                : "❌ Your blood request was declined by " . $donor_name . ".";

            $n = $conn->prepare("INSERT INTO notifications (user_id, user_role, message, is_read, created_at)
                                 VALUES (?, 'receiver', ?, 0, NOW())");
            $n->bind_param("is", $receiver_id, $noteMsg);
            $n->execute();
            $n->close();
        }

        $msg = "Request marked as $status.";
    }
    $stmt->close();
}

/* FETCH REQUESTS */
$stmt = $conn->prepare("
    SELECT r.id AS request_id, r.status, r.request_date,
           rec.fullname AS receiver_name,
           rec.email AS receiver_email,
           rec.city AS receiver_city,
           rec.blood_group AS receiver_blood_group,
           rec.phone AS receiver_phone
    FROM requests r
    JOIN receivers rec ON r.receiver_id = rec.id
    WHERE r.donor_id=?
    ORDER BY r.request_date DESC
");
$stmt->bind_param("i", $donor_id);
$stmt->execute();
$requests = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Donor Dashboard</title>
<style>
body{margin:0;font-family:Poppins,sans-serif;background:#333;color:#fff}
header{display:flex;justify-content:space-between;align-items:center;padding:18px;background:#fff;color:#333}
.btn{background:#b30000;color:#fff;padding:8px 15px;border-radius:6px;text-decoration:none;font-weight:600}
.container{padding:40px;max-width:1100px;margin:auto}
table{width:100%;border-collapse:collapse;background:#fff;color:#333}
th,td{padding:12px;border-bottom:1px solid #eee}
th{background:#ff6b4a;color:#fff}
.badge{padding:6px 10px;border-radius:999px;font-weight:800;font-size:13px}
.badge.pending{background:#ffe0a3}
.badge.accepted{background:#c9f7d5}
.badge.declined{background:#ffd0d0}
.btn-accept{background:#2b9e4a;color:#fff;padding:6px 10px;border-radius:6px;border:none}
.btn-decline{background:#e74c3c;color:#fff;padding:6px 10px;border-radius:6px;border:none}
</style>
</head>

<body>

<header>
<form method="post">
<input type="hidden" name="current_status" value="<?= $donor_status ?>">
<button name="toggle_status"
style="background:<?= $donor_status=='Available'?'#28a745':'#6c757d' ?>;color:#fff;padding:8px 14px;border:none;border-radius:8px">
<?= $donor_status=='Available'?'🟢 Available':'⚪ Unavailable' ?>
</button>
</form>

<b>Welcome, <?= htmlspecialchars($donor_name) ?></b>

<div>
<a class="btn" href="../index.php">🏠 Home</a>
<a class="btn" href="donor_notifications.php">🔔 Notifications (<?= $unreadCount ?>)</a>
<a class="btn" href="donor_history.php">📜 History</a>

<form method="post" style="display:inline">
<button class="btn" name="logout">Logout</button>
</form>
</div>
</header>

<div class="container">

<h1>Blood Requests Received</h1>

<?php if($msg): ?><p style="color:lightgreen"><?= htmlspecialchars($msg) ?></p><?php endif; ?>

<table>
<tr>
<th>ID</th><th>Receiver</th><th>Email</th><th>City</th>
<th>Blood</th><th>Phone</th><th>Status</th><th>Date</th><th>Timeline</th><th>Action</th>
</tr>

<?php foreach($requests as $r):
$st = strtolower($r['status']);
?>
<tr>
<td><?= $r['request_id'] ?></td>
<td><?= htmlspecialchars($r['receiver_name']) ?></td>
<td><?= htmlspecialchars($r['receiver_email']) ?></td>
<td><?= htmlspecialchars($r['receiver_city']) ?></td>
<td><?= htmlspecialchars($r['receiver_blood_group']) ?></td>

<td>
<?php if($r['status']=='Accepted'): ?>
<?= htmlspecialchars($r['receiver_phone']) ?>
<a href="tel:<?= htmlspecialchars($r['receiver_phone']) ?>">📞</a>
<a target="_blank" href="https://wa.me/91<?= htmlspecialchars($r['receiver_phone']) ?>">💬</a>
<?php else: ?>
<?= htmlspecialchars(maskPhone($r['receiver_phone'])) ?>
<?php endif; ?>
</td>

<td><span class="badge <?= $st ?>"><?= htmlspecialchars($r['status']) ?></span></td>
<td><?= htmlspecialchars($r['request_date']) ?></td>

<td style="font-size:13px">
🕒 Requested<br>
📌 <?= htmlspecialchars($r['status']) ?>
</td>

<td>
<?php if($st=='pending'): ?>
<form method="post" style="display:inline">
<input type="hidden" name="request_id" value="<?= (int)$r['request_id'] ?>">
<input type="hidden" name="new_status" value="Accepted">
<button class="btn-accept" type="submit">Accept</button>
</form>
<form method="post" style="display:inline">
<input type="hidden" name="request_id" value="<?= (int)$r['request_id'] ?>">
<input type="hidden" name="new_status" value="Declined">
<button class="btn-decline" type="submit">Decline</button>
</form>
<?php else: ?> — <?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</table>

</div>
</body>
</html>
