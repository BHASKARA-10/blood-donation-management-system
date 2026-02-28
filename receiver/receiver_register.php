<?php
include('../db_connect.php');

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullname     = trim($_POST['fullname']);
    $email        = trim($_POST['email']);
    $password_raw = $_POST['password'];
    $blood_group  = $_POST['blood_group'];
    $city         = $_POST['city'];
    $phone        = trim($_POST['phone']);

    // ✅ HASH PASSWORD (IMPORTANT)
    $password = password_hash($password_raw, PASSWORD_DEFAULT);

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM receivers WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $error = "Email already registered!";
        $check->close();
    } else {
        $check->close();

        // Insert receiver
        $stmt = $conn->prepare(
            "INSERT INTO receivers (fullname, email, password, blood_group, city, phone)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssssss",
            $fullname,
            $email,
            $password,
            $blood_group,
            $city,
            $phone
        );

       if ($stmt->execute()) {
    echo "<script>
            alert('Registration successful! Please login.');
            window.location.href='receiver_login.php';
          </script>";
    exit();
} else {
    $error = "Something went wrong. Please try again.";
}


        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Receiver Registration</title>
<link rel="stylesheet" href="../assets/ui.css">
</head>
<body>

<a href="../index.php" class="back-home">🏠 Back to Home</a>

<div class="card">
  <h2>🩸 Receiver Registration</h2>

  <?php if (!empty($error)): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <?php if (!empty($success)): ?>
    <div class="success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <form method="POST">
    <input type="text" name="fullname" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>

    <div class="password-wrap">
      <input type="password" name="password" id="rpass" placeholder="Password" required>
      <button type="button" class="toggle-pass" onclick="togglePass('rpass', this)">Show</button>
    </div>

    <input type="text" name="phone" placeholder="Mobile Number" required>

    <select name="blood_group" required>
      <option value="">Select Blood Group</option>
      <option>A+</option><option>A-</option>
      <option>B+</option><option>B-</option>
      <option>O+</option><option>O-</option>
      <option>AB+</option><option>AB-</option>
    </select>

    <select name="city" required>
      <option value="">Select City</option>
      <option>Anantapur</option>
      <option>Chittoor</option>
      <option>Guntur</option>
      <option>Kadapa</option>
      <option>Kurnool</option>
      <option>Nellore</option>
      <option>Ongole</option>
      <option>Rajahmundry</option>
      <option>Tirupati</option>
      <option>Vijayawada</option>
      <option>Visakhapatnam</option>
      <option>Vizianagaram</option>
    </select>

    <button class="primary-btn" type="submit">Register</button>
  </form>

  <div class="bottom-text">
    Already have an account?
    <a class="link" href="receiver_login.php">Login</a>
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
