<?php
session_start();
include '../session_timeout.php';

include '../db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
$admin_username = $_SESSION['admin_username'] ?? 'Admin';

$total_donors = $conn->query("SELECT COUNT(*) AS c FROM donors")->fetch_assoc()['c'];
$total_receivers = $conn->query("SELECT COUNT(*) AS c FROM receivers")->fetch_assoc()['c'];
$total_requests = $conn->query("SELECT COUNT(*) AS c FROM requests")->fetch_assoc()['c'];
$accepted = $conn->query("SELECT COUNT(*) AS c FROM requests WHERE status='Accepted'")->fetch_assoc()['c'];
$declined = $conn->query("SELECT COUNT(*) AS c FROM requests WHERE status='Declined'")->fetch_assoc()['c'];
$pending = $conn->query("SELECT COUNT(*) AS c FROM requests WHERE status='Pending'")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
  *{box-sizing:border-box;font-family:"Poppins",sans-serif;}
  body{margin:0;background:#333;color:#fff;}

  header{
    display:flex;justify-content:space-between;align-items:center;
    padding:18px 28px;background:#fff;color:#333;
  }
  .right-buttons{display:flex;gap:10px;align-items:center;}
  .btn-home{
    background:#b30000;color:#fff;padding:8px 15px;border-radius:6px;
    text-decoration:none;font-weight:600;font-size:14px;
  }
  .btn-home:hover{background:#800000;}
  .logout{
    background:#ff5c57;color:#fff;padding:8px 15px;border-radius:6px;
    text-decoration:none;font-weight:600;font-size:14px;
  }
  .logout:hover{background:#e0433e;}

  .container{padding:40px;max-width:1100px;margin:0 auto;}
  h1{color:#ffd700;text-align:center;margin:0 0 20px;}

  .cards{
    display:flex;flex-wrap:wrap;gap:15px;justify-content:center;
  }
  .card{
    background:#fff;color:#333;
    width:240px;padding:18px;border-radius:12px;
    box-shadow:0 10px 22px rgba(0,0,0,0.18);
    text-align:center;
  }
  .card h3{margin:0 0 8px;color:#b30000;}
  .card p{margin:0;font-size:26px;font-weight:800;}
</style>
</head>
<body>

<header>
  <div style="font-weight:700;">Welcome, <?= htmlspecialchars($admin_username) ?> (Admin)</div>
  <div class="right-buttons">
    <a class="btn-home" href="../index.php">🏠 Back to Home</a>
    <a class="logout" href="admin_logout.php">Logout</a>
  </div>
</header>

<div class="container">
  <div style="text-align:center; margin-top:25px;">
  <a href="admin_requests.php" style="
    background:#ff6b4a;
    color:white;
    padding:12px 20px;
    border-radius:10px;
    text-decoration:none;
    font-weight:800;
    display:inline-block;
  ">📋 View All Requests</a>
</div>

  <h1>System Overview</h1>

  <div class="cards">
    <div class="card"><h3>Total Donors</h3><p><?= (int)$total_donors ?></p></div>
    <div class="card"><h3>Total Receivers</h3><p><?= (int)$total_receivers ?></p></div>
    <div class="card"><h3>Total Requests</h3><p><?= (int)$total_requests ?></p></div>
    <div class="card"><h3>Accepted</h3><p><?= (int)$accepted ?></p></div>
    <div class="card"><h3>Declined</h3><p><?= (int)$declined ?></p></div>
    <div class="card"><h3>Pending</h3><p><?= (int)$pending ?></p></div>
  </div>
</div>

</body>
</html>
