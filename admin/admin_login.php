<?php
session_start();
include '../db_connect.php';

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username && $password) {
        // Using MD5 hash (matches inserted password)
        $sql = "SELECT * FROM admins WHERE username = ? AND password = MD5(?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_username'] = $row['username'];
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $msg = "Invalid username or password!";
        }
    } else {
        $msg = "Please enter both fields!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>

<style>
  *{margin:0;padding:0;box-sizing:border-box;font-family:"Poppins",sans-serif;}
  body{
    background:#f5f5f5;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    position:relative;
  }

  .back-home{
    position:absolute;
    top:20px;
    right:30px;
    background:#e74c3c;
    color:#fff;
    padding:12px 22px;
    border-radius:10px;
    text-decoration:none;
    font-weight:700;
    box-shadow:0 3px 10px rgba(0,0,0,0.15);
  }
  .back-home:hover{background:#c0392b;}

  .card{
    background:#ffffff;
    padding:45px 55px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 10px 22px rgba(0,0,0,0.18);
    width:420px;
  }
  h2{
    color:#b30000;
    font-size:34px;
    margin-bottom:22px;
  }
  input{
    width:100%;
    padding:12px 14px;
    margin:12px 0;
    border-radius:10px;
    border:1px solid #ddd;
    font-size:16px;
    outline:none;
  }
  button{
    width:100%;
    background:#b30000;
    color:#fff;
    padding:12px;
    border:none;
    border-radius:10px;
    font-size:18px;
    font-weight:700;
    cursor:pointer;
  }
  button:hover{background:#800000;}
  .msg{color:red;margin-bottom:12px;font-weight:600;}
</style>
</head>
<body>

<a href="../index.php" class="back-home">🏠 Back to Home</a>

<div class="card">
  <h2>Admin Login</h2>

  <?php if (!empty($msg)): ?>
    <div class="msg"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>

  <form method="post">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
  </form>
</div>

</body>
</html>
