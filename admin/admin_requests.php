<?php
session_start();
include '../session_timeout.php';

include '../db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$admin_username = $_SESSION['admin_username'] ?? 'Admin';

// Filter
$status_filter = $_GET['status'] ?? 'All';
$allowed = ['All', 'Pending', 'Accepted', 'Declined'];
if (!in_array($status_filter, $allowed)) $status_filter = 'All';

$msg = "";

// Optional: Admin updates request status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_id'], $_POST['new_status'])) {
    $request_id = (int) $_POST['request_id'];
    $new_status = $_POST['new_status'];

    if (in_array($new_status, ['Pending', 'Accepted', 'Declined'])) {
        $u = $conn->prepare("UPDATE requests SET status = ? WHERE id = ?");
        $u->bind_param("si", $new_status, $request_id);
        if ($u->execute()) $msg = "✅ Request #$request_id updated to $new_status.";
        else $msg = "❌ Failed to update: " . htmlspecialchars($u->error);
        $u->close();
    }
}

// Fetch all requests with donor + receiver info
$sql = "
  SELECT r.id AS request_id, r.status, r.request_date,
         d.id AS donor_id, d.name AS donor_name, d.email AS donor_email, d.phone AS donor_phone, d.city AS donor_city, d.blood_group AS donor_blood,
         rec.id AS receiver_id, rec.fullname AS receiver_name, rec.email AS receiver_email, rec.city AS receiver_city, rec.blood_group AS receiver_blood
  FROM requests r
  JOIN donors d ON r.donor_id = d.id
  JOIN receivers rec ON r.receiver_id = rec.id
";

if ($status_filter !== 'All') {
    $sql .= " WHERE r.status = ? ";
}
$sql .= " ORDER BY r.request_date DESC, r.id DESC";

$stmt = $conn->prepare($sql);
if ($status_filter !== 'All') {
    $stmt->bind_param("s", $status_filter);
}
$stmt->execute();
$res = $stmt->get_result();
$rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Requests Panel</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
  *{box-sizing:border-box;font-family:"Poppins",sans-serif;}
  body{margin:0;background:#333;color:#fff;}

  header{
    display:flex;justify-content:space-between;align-items:center;
    padding:18px 28px;background:#fff;color:#333;
  }
  .right{display:flex;gap:10px;align-items:center;}
  .btn{
    padding:8px 15px;border-radius:6px;text-decoration:none;
    font-weight:600;font-size:14px;display:inline-block;border:none;cursor:pointer;
  }
  .btn-home{background:#b30000;color:#fff;}
  .btn-home:hover{background:#800000;}
  .btn-back{background:#ff6b4a;color:#fff;}
  .btn-back:hover{background:#ff4e27;}
  .btn-logout{background:#ff5c57;color:#fff;}
  .btn-logout:hover{background:#e0433e;}

  .container{padding:35px;max-width:1300px;margin:0 auto;}
  h1{color:#ffd700;text-align:center;margin:0 0 10px;}
  .sub{color:#ddd;text-align:center;margin-bottom:18px;}

  .filters{display:flex;justify-content:center;gap:10px;flex-wrap:wrap;margin:10px 0 20px;}
  .filters a{
    background:#fff;color:#333;padding:8px 14px;border-radius:20px;text-decoration:none;font-weight:700;
  }
  .filters a.active{background:#ff6b4a;color:#fff;}

  .msg{max-width:900px;margin:0 auto 16px;text-align:center;font-weight:700;color:#90ee90;}
  .msg.err{color:#ffb3b3;}

  table{
    width:100%;border-collapse:collapse;background:#fff;color:#333;border-radius:8px;overflow:hidden;
  }
  th,td{padding:12px;border-bottom:1px solid #eee;text-align:left;vertical-align:top;}
  th{background:#ff6b4a;color:#fff;white-space:nowrap;}
  .small{font-size:12px;color:#666;}
  .badge{padding:6px 10px;border-radius:999px;font-weight:800;font-size:13px;display:inline-block;}
  .pending{background:#ffe0a3;color:#8a5a00;}
  .accepted{background:#c9f7d5;color:#0b6b2f;}
  .declined{background:#ffd0d0;color:#9b1c1c;}

  select{padding:8px 10px;border-radius:8px;border:1px solid #ccc;}
  .update-btn{background:#2b9e4a;color:#fff;padding:8px 12px;border-radius:8px;border:none;font-weight:800;}
  .update-btn:hover{background:#24863f;}

  @media(max-width:900px){
    .container{padding:20px;}
    table{font-size:14px;}
  }
</style>
</head>
<body>

<header>
  <div style="font-weight:700;">Welcome, <?= htmlspecialchars($admin_username) ?> (Admin) • Requests Panel</div>
  <div class="right">
    <a class="btn btn-home" href="../index.php">🏠 Back to Home</a>
    <a class="btn btn-back" href="admin_dashboard.php">⬅ Dashboard</a>
    <a class="btn btn-logout" href="admin_logout.php">Logout</a>
  </div>
</header>

<div class="container">
  <h1>All Requests</h1>
  <div class="sub">Filter, review, and (optionally) update request status.</div>

  <div class="filters">
    <?php foreach (['All','Pending','Accepted','Declined'] as $s): ?>
      <a class="<?= $status_filter===$s?'active':'' ?>" href="?status=<?= $s ?>"><?= $s ?></a>
    <?php endforeach; ?>
  </div>

  <?php if (!empty($msg)): ?>
    <div class="msg"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>

  <?php if (!empty($rows)): ?>
    <table>
      <tr>
        <th>Req ID</th>
        <th>Receiver</th>
        <th>Donor</th>
        <th>Status</th>
        <th>Date</th>
        <th>Admin Action</th>
      </tr>

      <?php foreach ($rows as $r):
        $st = strtolower($r['status'] ?? 'pending');
      ?>
        <tr>
          <td><b>#<?= (int)$r['request_id'] ?></b></td>

          <td>
            <b><?= htmlspecialchars($r['receiver_name'] ?? '') ?></b><br>
            <?= htmlspecialchars($r['receiver_email'] ?? '') ?><br>
            <span class="small"><?= htmlspecialchars(($r['receiver_blood'] ?? '') . " • " . ($r['receiver_city'] ?? '')) ?></span>
          </td>

          <td>
            <b><?= htmlspecialchars($r['donor_name'] ?? '') ?></b><br>
            <?= htmlspecialchars($r['donor_email'] ?? '') ?><br>
            <?= htmlspecialchars($r['donor_phone'] ?? '') ?><br>
            <span class="small"><?= htmlspecialchars(($r['donor_blood'] ?? '') . " • " . ($r['donor_city'] ?? '')) ?></span>
          </td>

          <td>
            <span class="badge <?= $st ?>"><?= htmlspecialchars($r['status'] ?? 'Pending') ?></span>
          </td>

          <td><?= htmlspecialchars($r['request_date'] ?? '') ?></td>

          <td>
            <form method="post" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
              <input type="hidden" name="request_id" value="<?= (int)$r['request_id'] ?>">
              <select name="new_status">
                <option value="Pending"  <?= ($r['status']==='Pending')?'selected':'' ?>>Pending</option>
                <option value="Accepted" <?= ($r['status']==='Accepted')?'selected':'' ?>>Accepted</option>
                <option value="Declined" <?= ($r['status']==='Declined')?'selected':'' ?>>Declined</option>
              </select>
              <button class="update-btn" type="submit">Update</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php else: ?>
    <p style="text-align:center;color:#ccc;">No requests found.</p>
  <?php endif; ?>

</div>
</body>
</html>
