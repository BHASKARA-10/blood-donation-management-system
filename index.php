<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blood Donation System</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      background: url('assets/background.png') no-repeat center center fixed;
      background-size: cover;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      color: white;
    }

    .overlay {
      background: rgba(0, 0, 0, 0.6);
      padding: 40px;
      border-radius: 15px;
      text-align: center;
      max-width: 800px;
      width: 90%;
    }

    h1 {
      font-size: 2.5rem;
      font-weight: 700;
      margin-bottom: 30px;
      text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.8);
    }

    .button-container {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 25px;
    }

    .button-container a {
      text-decoration: none;
      background-color: #3498db;
      color: white;
      padding: 15px 35px;
      border-radius: 10px;
      transition: background 0.3s, transform 0.2s;
      font-size: 18px;
      font-weight: 600;
    }

    .button-container a:hover {
      background-color: #1d6fa5;
      transform: translateY(-3px);
    }

    footer {
      position: absolute;
      bottom: 15px;
      color: #eee;
      font-size: 14px;
      text-align: center;
      width: 100%;
    }
  </style>
</head>
<body>
  <div class="overlay">
    <h1>Donate Blood, Be a Hero...</h1>
    <div class="button-container">
      <a href="donor/donor_home.php">DONOR</a>
      <a href="receiver/receiver_home.php">RECEIVER</a>
      <a href="admin/admin_login.php">ADMIN</a>
      

    </div>
  </div>

  <footer>
    © 2025 Blood Donation System | Save Lives, Give Blood
  </footer>
</body>
</html>
