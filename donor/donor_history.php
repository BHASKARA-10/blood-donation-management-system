<?php
session_start();
include '../session_timeout.php';

include '../db_connect.php';

if (!isset($_SESSION['donor_id'])) {
    header("Location: donor_login.php");
    exit();
}

$donor_id = (int) $_SESSION['donor_id'];
$donor_name = $_SESSION['donor_name'] ?? 'Donor';

// Filter
$status_filter = $_GET['status'] ?? 'All';
$allowed = ['All', 'Pending', 'Accepted', 'Declined'];
if (!in_array($status_filter, $allowed)) $status_filter = 'All';

$sql = "
  SELECT r.id AS request_id, r.status, r.request_date,
         rec.fullname AS receiver_name, rec.email AS receiver_email,
         rec.city AS receiver_city, rec.blood_group AS receiver_blood_group,
         rec.phone AS receiver_phone
  FROM requests r
  JOIN receivers rec ON r.receiver_id = rec.id
  WHERE r.donor_id = ?
";

if ($status_filter !== 'All') {
  $sql .= " AND r.status = ? ";
}
$sql .= " ORDER BY r.request_date DESC, r.id DESC";

$stmt = $conn->prepare($sql);
if ($status_filter === 'All') {
  $stmt->bind_param("i", $donor_id);
} else {
  $stmt->bind_param("is", $donor_id, $status_filter);
}
$stmt->execute();
$res = $stmt->get_result();
$rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Donor - Request History</title>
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
    font-weight:600;font-size:14px;display:inline-block;
  }
  .btn-home{background:#b30000;color:#fff;}
  .btn-home:hover{background:#800000;}
  .btn-back{background:#ff6b4a;color:#fff;}
  .btn-back:hover{background:#ff4e27;}

  .container{padding:40px;max-width:1200px;margin:0 auto;}
  h1{color:#ffd700;text-align:center;margin:0 0 18px;}

  .filters{display:flex;justify-content:center;gap:10px;flex-wrap:wrap;margin:10px 0 20px;}
  .filters a{
    background:#fff;color:#333;padding:8px 14px;border-radius:20px;text-decoration:none;font-weight:700;
  }
  .filters a.active{background:#ff6b4a;color:#fff;}

  table{
    width:100%;border-collapse:collapse;background:#fff;color:#333;border-radius:8px;overflow:hidden;
  }
  th,td{padding:12px;border-bottom:1px solid #eee;text-align:left;}
  th{background:#ff6b4a;color:#fff;}
  .badge{padding:6px 10px;border-radius:999px;font-weight:800;font-size:13px;display:inline-block;}
  .pending{background:#ffe0a3;color:#8a5a00;}
  .accepted{background:#c9f7d5;color:#0b6b2f;}
  .declined{background:#ffd0d0;color:#9b1c1c;}
</style>
</head>
<body>

<header>
  <div style="font-weight:700;"><?= htmlspecialchars($donor_name) ?> (Donor) • History</div>
  <div class="right">
    <a class="btn btn-home" href="../index.php">🏠 Back to Home</a>
    <a class="btn btn-back" href="donor_dashboard.php">⬅ Back to Dashboard</a>
  </div>
</header>

<div class="container">
  <h1>Request History</h1>

  <div class="filters">
    <?php foreach (['All','Pending','Accepted','Declined'] as $s): ?>
      <a class="<?= $status_filter===$s?'active':'' ?>" href="?status=<?= $s ?>"><?= $s ?></a>
    <?php endforeach; ?>
  </div>

  <?php if (!empty($rows)): ?>
    <table>
      <tr>
        <th>ID</th><th>Receiver</th><th>Email</th><th>City</th><th>Blood</th><th>Phone</th><th>Status</th><th>Date</th>
      </tr>
      <?php foreach ($rows as $r): 
        $st = strtolower($r['status'] ?? 'pending');
      ?>
        <tr>
          <td><?= (int)$r['request_id'] ?></td>
          <td><?= htmlspecialchars($r['receiver_name'] ?? '') ?></td>
          <td><?= htmlspecialchars($r['receiver_email'] ?? '') ?></td>
          <td><?= htmlspecialchars($r['receiver_city'] ?? '') ?></td>
          <td><?= htmlspecialchars($r['receiver_blood_group'] ?? '') ?></td>
          <td><?= htmlspecialchars($r['receiver_phone'] ?? '') ?></td>
          <td>
            <span class="badge <?= $st ?>"><?= htmlspecialchars($r['status'] ?? 'Pending') ?></span>
          </td>
          <td><?= htmlspecialchars($r['request_date'] ?? '') ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php else: ?>
    <p style="text-align:center;color:#ccc;">No requests found.</p>
  <?php endif; ?>
</div>

</body>
</html>
