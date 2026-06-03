<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];
    $sql = "SELECT * FROM users WHERE remember_token = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['fullname'] = $user['fullname'];
        header("Location: Vault.php");
        exit();
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];

            if ($remember) {
                $token = bin2hex(random_bytes(16));
                setcookie("remember_token", $token, time() + (86400 * 30), "/");
                $update = $conn->prepare("UPDATE users SET remember_token=? WHERE id=?");
                $update->bind_param("si", $token, $user['id']);
                $update->execute();
            }

            header("Location: Vault.php");
            exit();
        } else {
            $error = "Incorrect password. Please try again.";
        }
    } else {
        $error = "No account found with that email.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>QuestGEN | Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <style>
    /* ===== RESET & BASE ===== */
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
    }

    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #5b33b6, #4a90e2);
      overflow: hidden;
      color: #333;
    }

    /* ===== Animated Background Gradient ===== */
    @keyframes gradientMove {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    body::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: linear-gradient(120deg, #5b33b6, #7c4dff, #4a90e2);
      background-size: 200% 200%;
      animation: gradientMove 10s ease infinite;
      z-index: -2;
    }

    body::after {
      content: "";
      position: absolute;
      top: -50px; left: -50px;
      width: 150%; height: 150%;
      background: radial-gradient(circle at top right, rgba(255,255,255,0.15), transparent 70%);
      z-index: -1;
    }

    /* ===== CONTAINER ===== */
    .container {
      width: 400px;
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(12px);
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.25);
      padding: 40px 30px;
      text-align: center;
      color: #fff;
      animation: fadeIn 0.8s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* ===== LOGO ===== */
    .logo {
      font-size: 2rem;
      font-weight: 700;
      color: #fff;
      margin-bottom: 25px;
      letter-spacing: 1px;
    }

    /* ===== FORM ===== */
    form {
      width: 100%;
      text-align: left;
    }

    .form-group {
      margin-bottom: 20px;
      position: relative;
    }

    .form-group label {
      display: block;
      font-weight: 500;
      margin-bottom: 8px;
      color: #f5f5f5;
    }

    .form-group input {
      width: 100%;
      padding: 12px 40px 12px 15px;
      border: none;
      border-radius: 8px;
      background: rgba(255, 255, 255, 0.15);
      color: #fff;
      font-size: 15px;
      transition: all 0.3s ease;
      outline: none;
    }

    .form-group input:focus {
      box-shadow: 0 0 10px rgba(255,255,255,0.3);
      background: rgba(255, 255, 255, 0.25);
    }

    .form-group .password-toggle {
      position: absolute;
      right: 12px;
      top: 38px;
      color: #ccc;
      cursor: pointer;
      transition: color 0.3s ease;
    }

    .form-group .password-toggle:hover {
      color: #fff;
    }

    /* ===== OPTIONS ===== */
    .options {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: -10px;
    }

    .options label {
      font-size: 0.9rem;
      color: #ddd;
    }

    .forgot-password {
      color: #c2d9ff;
      font-size: 0.9rem;
      text-decoration: none;
    }

    .forgot-password:hover {
      text-decoration: underline;
    }

    /* ===== BUTTON ===== */
    .sign-in-button {
      width: 100%;
      margin-top: 25px;
      padding: 12px;
      background: linear-gradient(90deg, #4a90e2, #7b5fff);
      border: none;
      border-radius: 50px;
      color: #fff;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      box-shadow: 0 8px 20px rgba(74, 144, 226, 0.4);
      transition: all 0.3s ease;
    }

    .sign-in-button:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 30px rgba(74, 144, 226, 0.5);
      background: linear-gradient(90deg, #5b33b6, #4a90e2);
    }

    /* ===== FOOTER TEXT ===== */
    .note {
      font-size: 12px;
      color: #ccc;
      margin-top: 15px;
      text-align: justify;
    }

    .sign-up {
      margin-top: 25px;
      color: #eee;
      font-size: 0.9rem;
      text-align: center;
    }

    .sign-up a {
      color: #fff;
      font-weight: 600;
      text-decoration: none;
    }

    .sign-up a:hover {
      text-decoration: underline;
    }

    /* ===== ERROR MESSAGE ===== */
    .error {
      background: rgba(255, 0, 0, 0.15);
      border-left: 4px solid #ff4c4c;
      color: #ffdede;
      padding: 10px;
      border-radius: 6px;
      margin-bottom: 15px;
      text-align: center;
      font-size: 0.95rem;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 450px) {
      .container {
        width: 90%;
        padding: 30px 20px;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <div class="logo">QuestGEN</div>

  <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>

  <form method="POST">
    <div class="form-group">
      <label for="email">Email Address</label>
      <input type="email" name="email" id="email" placeholder="Enter your email" required>
    </div>

    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" name="password" id="password" placeholder="Enter your password" required>
      <i class="fas fa-eye password-toggle" onclick="togglePassword()"></i>
    </div>

    <div class="options">
      <div>
        <input type="checkbox" id="remember" name="remember">
        <label for="remember">Keep me signed in</label>
      </div>
      <a href="forgot_password.php" class="forgot-password">Forgot password?</a>
    </div>

    <button type="submit" class="sign-in-button">Login</button>

    <p class="note">※ For your security, leave “Keep me signed in” unchecked if you’re on a shared device.</p>

    <div class="sign-up">
      Don’t have an account? <a href="Signup.php">Sign up</a>
    </div>
  </form>
</div>

<script>
function togglePassword() {
  const pass = document.getElementById("password");
  pass.type = pass.type === "password" ? "text" : "password";
}
</script>

</body>
</html>