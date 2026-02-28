<?php
session_start();
include('../db_connect.php');

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT id, fullname, email, password FROM receivers WHERE email = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $res->num_rows === 1) {
        $row = $res->fetch_assoc();
        $dbPass = $row['password'];

        // ✅ If stored password is hashed -> verify hash
        // ✅ Else -> compare as plain text (old accounts)
        $isHashed = (strpos($dbPass, '$2y$') === 0 || strpos($dbPass, '$argon2') === 0);

        $ok = $isHashed ? password_verify($password, $dbPass) : ($password === $dbPass);

        if ($ok) {
            $_SESSION['receiver_id'] = $row['id'];
            $_SESSION['receiver_name'] = $row['fullname'];
            $_SESSION['receiver_email'] = $row['email'];

            header("Location: receiver_dashboard.php");
            exit();
        } else {
            $error = "Invalid email or password.";
        }
    } else {
        $error = "Invalid email or password.";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Receiver Login</title>

<link rel="stylesheet" href="../assets/ui.css">
</head>
<body>

<a href="../index.php" class="back-home">🏠 Back to Home</a>

<div class="card">
  <h2>🔐 Receiver Login</h2>

  <?php if (!empty($error)): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST">
    <input type="email" name="email" placeholder="Email" required>

    <div class="password-wrap">
      <input type="password" name="password" id="rpass" placeholder="Password" required>
      <button type="button" class="toggle-pass" onclick="togglePass('rpass', this)">Show</button>
    </div>

    <button class="primary-btn" type="submit">Login</button>
  </form>

  <div class="links">
    <a href="receiver_register.php">Create Account</a>
  </div>

  <div class="bottom-text">
    Don’t have an account? <a class="link" href="receiver_register.php">Register</a>
  </div>
</div>

<script>
function togglePass(id, btn){
  const p = document.getElementById(id);
  if(p.type==="password"){ p.type="text"; btn.textContent="Hide"; }
  else{ p.type="password"; btn.textContent="Show"; }
}
</script>

</body>
</html>
