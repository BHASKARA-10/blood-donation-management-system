<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Receiver Portal - Blood Donation System</title>
  <style>
    *{margin:0;padding:0;box-sizing:border-box;font-family:"Poppins",sans-serif;}
    body{
      background:url('../assets/receive_blood.jpg') no-repeat center center fixed;
      background-size:cover;height:100vh;display:flex;justify-content:center;align-items:center;color:white;
    }
    .overlay{background:rgba(0,0,0,0.6);padding:40px;border-radius:15px;text-align:center;max-width:700px;width:90%;}
    h1{font-size:2.2rem;font-weight:700;margin-bottom:30px;text-shadow:2px 2px 10px rgba(0,0,0,0.8);}
    .button-container{display:flex;justify-content:center;flex-wrap:wrap;gap:25px;}
    .button-container a{
      text-decoration:none;background-color:#e74c3c;color:white;padding:15px 35px;border-radius:10px;
      transition:background 0.3s,transform 0.2s;font-size:18px;font-weight:600;
    }
    .button-container a:hover{background-color:#c0392b;transform:translateY(-3px);}
    footer{position:absolute;bottom:15px;color:#eee;font-size:14px;text-align:center;width:100%;}
    .back-home{
      position:absolute;top:20px;right:30px;background:#b30000;color:#fff;padding:10px 18px;
      border-radius:10px;text-decoration:none;font-weight:700;
    }
    .back-home:hover{background:#800000;}
  </style>
</head>
<body>

  <a class="back-home" href="../index.php">🏠 Back to Home</a>

  <div class="overlay">
    <h1>Receiver Portal</h1>

    <div class="button-container">
      <!-- ✅ THIS MUST GO TO REGISTER -->
      <a href="receiver_register.php">Register as Receiver</a>

      <!-- ✅ THIS MUST GO TO LOGIN -->
      <a href="receiver_login.php">Receiver Login</a>
    </div>
  </div>

  <footer>© 2025 Blood Donation System | Together We Save Lives</footer>
</body>
</html>
