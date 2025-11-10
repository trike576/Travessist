<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$database = "fplogin"; // ✅ your database name

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $sql = "SELECT * FROM users WHERE email='$email'";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    if (password_verify($password, $row['password'])) {
      $_SESSION['username'] = $row['username'];
      header("Location: welcome.php");
      exit();
    } else {
      echo "<script>alert('Invalid password!');</script>";
    }
  } else {
    echo "<script>alert('No account found with that email!');</script>";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In - Register and Login</title>
  <style>
    /* General Styles */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    /* Main Container */
    .login-container {
      background: white;
      padding: 50px;
      border-radius: 12px;
      box-shadow: 0 15px 50px rgba(0, 0, 0, 0.2);
      width: 100%;
      max-width: 420px;
    }

    /* Heading */
    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 35px;
      font-size: 32px;
      font-weight: 600;
      letter-spacing: -0.5px;
    }

    /* Form Group */
    .form-group {
      margin-bottom: 25px;
    }

    /* Labels */
    label {
      display: block;
      color: #666;
      margin-bottom: 10px;
      font-size: 13px;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    /* Input Fields */
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 14px 0;
      border: none;
      border-bottom: 2px solid #ddd;
      font-size: 15px;
      color: #333;
      background: transparent;
      transition: border-color 0.3s ease;
      font-family: inherit;
    }

    input[type="email"]:focus,
    input[type="password"]:focus {
      outline: none;
      border-bottom-color: #667eea;
    }

    input[type="email"]::placeholder,
    input[type="password"]::placeholder {
      color: #999;
    }

    /* Recover Password Link */
    .recover-password {
      text-align: right;
      margin-bottom: 25px;
    }

    .recover-password a {
      color: #667eea;
      text-decoration: none;
      font-size: 13px;
      font-weight: 500;
      transition: color 0.3s;
    }

    .recover-password a:hover {
      color: #764ba2;
    }

    /* Submit Button */
    input[type="submit"] {
      width: 100%;
      padding: 14px;
      background: #0047ff;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.3s ease;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    input[type="submit"]:hover {
      background: #0039cc;
    }

    input[type="submit"]:active {
      transform: translateY(1px);
    }

    /* Divider */
    .divider {
      text-align: center;
      margin: 30px 0;
      color: #999;
      font-size: 13px;
      position: relative;
    }

    .divider::before {
      content: '';
      position: absolute;
      left: 0;
      top: 50%;
      width: 35%;
      height: 1px;
      background: #ddd;
    }

    .divider::after {
      content: '';
      position: absolute;
      right: 0;
      top: 50%;
      width: 35%;
      height: 1px;
      background: #ddd;
    }

    /* Social Login Buttons */
    .social-login {
      display: flex;
      gap: 15px;
      justify-content: center;
      margin: 30px 0;
    }

    .social-btn {
      width: 50px;
      height: 50px;
      border: 2px solid #eee;
      border-radius: 8px;
      background: white;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      transition: all 0.3s ease;
    }

    .social-btn:hover {
      border-color: #ddd;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    /* Sign Up Section */
    .signup-section {
      text-align: center;
      margin-top: 30px;
      padding-top: 25px;
      border-top: 1px solid #eee;
    }

    .signup-section p {
      color: #666;
      font-size: 14px;
      margin-bottom: 10px;
    }

    .signup-section a {
      color: #667eea;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s;
      font-size: 14px;
    }

    .signup-section a:hover {
      color: #764ba2;
    }

    /* Responsive */
    @media (max-width: 480px) {
      .login-container {
        padding: 35px 25px;
        margin: 20px;
      }

      h2 {
        font-size: 26px;
        margin-bottom: 25px;
      }

      input[type="email"],
      input[type="password"] {
        padding: 12px 0;
      }
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Sign In</h2>
    
    <form method="POST" action="">
      <div class="form-group">
        <label for="email">📧 Email</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>
      </div>

      <div class="form-group">
        <label for="password">🔒 Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>
      </div>

      <div class="recover-password">
        <a href="recover.php">Recover Password</a>
      </div>

      <input type="submit" value="Sign In">
    </form>

    <div class="divider">or</div>

    <div class="social-login">
      <button class="social-btn" title="Sign in with Google">G</button>
      <button class="social-btn" title="Sign in with Facebook">f</button>
    </div>

    <div class="signup-section">
      <p>Don't Have an Account Yet?</p>
      <a href="register.php">Sign Up</a>
    </div>
  </div>
</body>
</html>