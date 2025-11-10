<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "fplogin"; // ✅ your database name

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $uname = $_POST['username'];
  $email = $_POST['email'];
  $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $checkEmail = "SELECT * FROM users WHERE email='$email'";
  $result = $conn->query($checkEmail);

  if ($result->num_rows > 0) {
    echo "<script>alert('Email already registered!');</script>";
  } else {
    $sql = "INSERT INTO users (username, email, password) VALUES ('$uname', '$email', '$pass')";
    if ($conn->query($sql) === TRUE) {
      echo "<script>alert('Registration successful!'); window.location='login.php';</script>";
    } else {
      echo "Error: " . $conn->error;
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Arial', sans-serif;
      background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }
    
    .container {
      background: white;
      padding: 50px 40px;
      border-radius: 20px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 420px;
    }
    
    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 40px;
      font-size: 32px;
      font-weight: 600;
    }
    
    .form-group {
      margin-bottom: 25px;
      position: relative;
    }
    
    .form-group i {
      position: absolute;
      left: 0;
      top: 50%;
      transform: translateY(-50%);
      color: #666;
      font-size: 18px;
      width: 20px;
    }
    
    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 15px 15px 15px 35px;
      border: none;
      border-bottom: 2px solid #ddd;
      font-size: 15px;
      transition: border-color 0.3s;
      background: transparent;
    }
    
    input[type="text"]::placeholder,
    input[type="email"]::placeholder,
    input[type="password"]::placeholder {
      color: #999;
    }
    
    input[type="text"]:focus,
    input[type="email"]:focus,
    input[type="password"]:focus {
      outline: none;
      border-bottom-color: #5b86e5;
    }
    
    .submit-btn {
      width: 100%;
      padding: 15px;
      background: #0040ff;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.3s;
      margin-top: 10px;
    }
    
    .submit-btn:hover {
      background: #0036dd;
    }
    
    .divider {
      text-align: center;
      margin: 25px 0;
      color: #999;
      position: relative;
    }
    
    .divider::before,
    .divider::after {
      content: '';
      position: absolute;
      top: 50%;
      width: 40%;
      height: 1px;
      background: #ddd;
    }
    
    .divider::before {
      left: 0;
    }
    
    .divider::after {
      right: 0;
    }
    
    .social-login {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin-bottom: 25px;
    }
    
    .social-btn {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      border: 1px solid #ddd;
      background: white;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.3s;
    }
    
    .social-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    .social-btn.google {
      color: #db4437;
      font-size: 22px;
    }
    
    .social-btn.facebook {
      color: #1877f2;
      font-size: 24px;
    }
    
    .login-link {
      text-align: center;
      color: #666;
      font-size: 14px;
    }
    
    .login-link a {
      color: #0040ff;
      text-decoration: none;
      font-weight: 600;
    }
    
    .login-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Register</h2>
    
    <form method="POST" action="">
      <div class="form-group">
        <i class="fas fa-user"></i>
        <input type="text" name="username" placeholder="user Name" required>
      </div>
      
      <div class="form-group">
        <i class="fas fa-envelope"></i>
        <input type="email" name="email" placeholder="Email" required>
      </div>
      
      <div class="form-group">
        <i class="fas fa-lock"></i>
        <input type="password" name="password" placeholder="Password" required>
      </div>
      
      <button type="submit" class="submit-btn">Sign Up</button>
    </form>
    
    <div class="divider">or</div>
    
    <div class="social-login">
      <div class="social-btn google">
        <i class="fab fa-google"></i>
      </div>
      <div class="social-btn facebook">
        <i class="fab fa-facebook-f"></i>
      </div>
    </div>
    
    <div class="login-link">
      Already Have an Account?<br>
      <a href="login.php">Sign In</a>
    </div>
  </div>
</body>
</html>