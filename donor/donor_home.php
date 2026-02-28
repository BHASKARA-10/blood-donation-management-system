<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Donor Portal</title>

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
    background:#5f5f5f;
    padding:55px 85px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 10px 22px rgba(0,0,0,0.25);
    min-width:720px;
  }
  .card h1{
    color:#fff;
    font-size:44px;
    margin-bottom:35px;
    text-shadow:2px 2px 8px rgba(0,0,0,0.8);
  }
  .btns{
    display:flex;
    justify-content:center;
    gap:30px;
    flex-wrap:wrap;
  }
  .btns a{
    background:#e74c3c;
    color:#fff;
    padding:16px 40px;
    border-radius:12px;
    text-decoration:none;
    font-size:20px;
    font-weight:700;
    transition:.2s;
    min-width:230px;
  }
  .btns a:hover{
    background:#c0392b;
    transform:translateY(-2px);
  }

  @media (max-width:820px){
    .card{min-width:auto;width:92%;padding:45px 25px;}
    .card h1{font-size:34px;}
  }
</style>
</head>

<body>
<a href="../index.php" class="back-home">🏠 Back to Home</a>

<div class="card">
  <h1>Donor Portal</h1>
  <div class="btns">
    <a href="donor_register.php">Register as Donor</a>
    <a href="donor_login.php">Donor Login</a>
  </div>
</div>

</body>
</html>
