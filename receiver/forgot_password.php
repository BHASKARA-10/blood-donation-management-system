<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password</title>
<link rel="stylesheet" href="../assets/ui.css">
</head>
<body>

<a href="../index.php" class="back-home">🏠 Back to Home</a>

<div class="card">
  <h2>Forgot Password</h2>
  <p style="color:#444; margin:10px 0 18px; line-height:1.4;">
    Enter your registered email. (Demo mode: you will get a message to contact admin.)
  </p>

  <form method="post">
    <input type="email" name="email" placeholder="Enter your email" required>
    <button class="primary-btn" type="submit">Submit</button>
  </form>

  <div class="bottom-text">
    Back to <a class="link" href="receiver_login.php">Login</a>
  </div>
</div>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  echo "<script>alert('If this email exists, please contact admin to reset your password (demo).');</script>";
}
?>

</body>
</html>
