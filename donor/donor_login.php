<?php
session_start();
include '../db_connect.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM donors WHERE email = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) die("Database query failed: " . $conn->error);

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows == 1) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['donor_id'] = $row['id'];
            $_SESSION['donor_name'] = $row['name'];
            header("Location: donor_dashboard.php");
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "No account found with this email.";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Donor Login</title>
<link rel="stylesheet" href="../assets/ui.css">
<link rel="stylesheet" href="/blood_donation_system/assets/ui.css">

</head>
<body>

<a href="../index.php" class="back-home">🏠 Back to Home</a>

<div class="card">
  <h2>🔐 Donor Login</h2>

  <?php if (!empty($error)): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST">
    <input type="email" name="email" placeholder="Email" required>

    <div class="password-wrap">
      <input type="password" name="password" id="dpass" placeholder="Password" required>
      <button type="button" class="toggle-pass" onclick="togglePass('dpass', this)">Show</button>
    </div>

    <button class="primary-btn" type="submit">Login</button>
  </form>

  <div class="links">
    <a href="forgot_password.php">Forgot Password?</a>
    <a href="donor_register.php">Create Account</a>
  </div>

  <div class="bottom-text">
    Don’t have an account? <a class="link" href="donor_register.php">Register</a>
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
