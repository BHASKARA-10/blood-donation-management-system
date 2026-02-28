<?php
include '../db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    // ✅ Check duplicate email
$check = $conn->prepare("SELECT id FROM donors WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo "<script>alert('This email is already registered as Donor. Please login.'); window.location='donor_login.php';</script>";
    exit();
}
$check->close();

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $blood_group = $_POST['blood_group'];
    $city = $_POST['city'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO donors (name, age, gender, email, password, blood_group, city, phone, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Available')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sissssss", $name, $age, $gender, $email, $password, $blood_group, $city, $phone);

    if ($stmt->execute()) {
        echo "<script>alert('Registration successful! You can now log in.'); window.location='donor_login.php';</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Donor Registration</title>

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
    background:#b30000;
    color:#fff;
    padding:10px 18px;
    border-radius:8px;
    text-decoration:none;
    font-weight:700;
    box-shadow:0 3px 10px rgba(0,0,0,0.15);
  }
  .back-home:hover{background:#800000;}

  .card{
    width:440px;
    background:#fff;
    padding:35px 35px 25px;
    border-radius:15px;
    box-shadow:0 10px 22px rgba(0,0,0,0.18);
    text-align:center;
  }

  h2{
    color:#b30000;
    font-size:30px;
    margin-bottom:18px;
  }

  input, select{
    width:100%;
    padding:12px 14px;
    margin:10px 0;
    border-radius:10px;
    border:1px solid #ccc;
    font-size:15px;
    outline:none;
  }

  button{
    width:100%;
    background:#e74c3c;
    color:#fff;
    padding:12px;
    border:none;
    border-radius:10px;
    font-size:18px;
    font-weight:700;
    cursor:pointer;
    margin-top:8px;
  }
  button:hover{background:#c0392b;}

  .bottom-text{
    margin-top:16px;
    font-size:16px;
  }
  .bottom-text a{
    color:#6a0dad;
    font-weight:700;
    text-decoration:none;
  }
  .bottom-text a:hover{ text-decoration:underline; }

  @media (max-width:520px){
    .card{width:92%;}
  }
</style>
</head>
<body>

<a href="../index.php" class="back-home">🏠 Back to Home</a>

<div class="card">
  <h2>🩸 Donor Registration</h2>

  <form method="POST">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="number" name="age" placeholder="Age" required>

    <select name="gender" required>
      <option value="">Select Gender</option>
      <option value="Male">Male</option>
      <option value="Female">Female</option>
    </select>

    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>

    <select name="blood_group" required>
      <option value="">Select Blood Group</option>
      <option value="A+">A+</option><option value="A-">A-</option>
      <option value="B+">B+</option><option value="B-">B-</option>
      <option value="O+">O+</option><option value="O-">O-</option>
      <option value="AB+">AB+</option><option value="AB-">AB-</option>
    </select>

    <select name="city" required>
      <option value="">Select City</option>
      <option value="Anantapur">Anantapur</option>
      <option value="Chittoor">Chittoor</option>
      <option value="Guntur">Guntur</option>
      <option value="Kadapa">Kadapa</option>
      <option value="Kurnool">Kurnool</option>
      <option value="Nellore">Nellore</option>
      <option value="Ongole">Ongole</option>
      <option value="Rajahmundry">Rajahmundry</option>
      <option value="Tirupati">Tirupati</option>
      <option value="Vijayawada">Vijayawada</option>
      <option value="Visakhapatnam">Visakhapatnam</option>
      <option value="Vizianagaram">Vizianagaram</option>
    </select>

    <input type="text" name="phone" placeholder="Phone Number" required>

    <button type="submit">Register</button>
  </form>

  <!-- ✅ Same line like Receiver -->
  <div class="bottom-text">
    Already have an account? <a href="donor_login.php">Login</a>
  </div>
</div>

</body>
</html>
