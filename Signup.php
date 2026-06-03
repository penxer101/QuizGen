<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php'; // Composer autoload
include 'connection.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($password !== $confirm) {
        $error = "⚠️ Passwords do not match.";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "⚠️ Email already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $token = bin2hex(random_bytes(16));

            $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, created_at, verification_token, is_verified)
                                    VALUES (?, ?, ?, NOW(), ?, 0)");
            $stmt->bind_param("ssss", $fullname, $email, $hash, $token);

            if ($stmt->execute()) {
                $verify_link = "http://localhost/System/verify.php?token=" . $token;
                $config = require __DIR__ . '/mail_config.php';

                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host       = $config['host'];
                    $mail->SMTPAuth   = true;
                    $mail->Username   = $config['username'];
                    $mail->Password   = $config['password'];
                    $mail->SMTPSecure = $config['secure'];
                    $mail->Port       = $config['port'];

                    $mail->setFrom($config['from_email'], $config['from_name']);
                    $mail->addAddress($email, $fullname);
                    $mail->isHTML(true);
                    $mail->Subject = 'Verify Your Email - QuestGEN';
                    $mail->Body = "
                        <h2>Welcome to QuestGEN, " . htmlspecialchars($fullname) . "!</h2>
                        <p>Click the button below to verify your email:</p>
                        <p><a href='$verify_link' style='background:#4a90e2;color:#fff;padding:10px 20px;border-radius:6px;text-decoration:none;'>Verify Email</a></p>
                        <p>If you didn’t sign up, just ignore this message.</p>
                    ";

                    $mail->send();
                    $success = "✅ Registration successful! Please check your email to verify your account.";
                } catch (Exception $e) {
                    $error = "⚠️ Email sending failed: " . htmlspecialchars($mail->ErrorInfo) .
                             "<br><small>Manual link: <a href='$verify_link'>$verify_link</a></small>";
                }
            } else {
                $error = "Database error: " . htmlspecialchars($stmt->error);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>QuestGEN | Sign Up</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <style>
    /* ===== RESET & BASE ===== */
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }

    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #5b33b6, #4a90e2);
      overflow: hidden;
      color: #333;
    }

    /* Animated Gradient */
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
      width: 420px;
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(12px);
      border-radius: 20px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.25);
      padding: 20px 30px;
      text-align: center;
      color: #fff;
      animation: fadeIn 0.8s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .logo {
      font-size: 2rem;
      font-weight: 700;
      color: #fff;
      margin-bottom: 25px;
      letter-spacing: 1px;
    }

    /* ===== FORM ===== */
    form { width: 100%; text-align: left; }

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
      outline: none;
      transition: all 0.3s ease;
    }

    .form-group input:focus {
      background: rgba(255,255,255,0.25);
      box-shadow: 0 0 10px rgba(255,255,255,0.3);
    }

    .password-toggle {
      position: absolute;
      right: 12px;
      top: 38px;
      color: #ccc;
      cursor: pointer;
      transition: color 0.3s ease;
    }

    .password-toggle:hover { color: #fff; }

    /* ===== ALERTS ===== */
    .alert {
      padding: 10px;
      border-radius: 8px;
      margin-bottom: 15px;
      font-size: 0.95rem;
      text-align: center;
    }
    .error { background: rgba(255,0,0,0.15); border-left: 4px solid #ff4c4c; color: #ffdede; }
    .success { background: rgba(0,255,0,0.15); border-left: 4px solid #00ff7f; color: #c8ffc8; }

    /* ===== BUTTON ===== */
    .sign-up-button {
      width: 100%;
      margin-top: 10px;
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

    .sign-up-button:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 30px rgba(74, 144, 226, 0.5);
      background: linear-gradient(90deg, #5b33b6, #4a90e2);
    }

    /* ===== FOOTER ===== */
    .sign-in {
      margin-top: 25px;
      color: #eee;
      font-size: 0.9rem;
      text-align: center;
    }

    .sign-in a {
      color: #fff;
      font-weight: 600;
      text-decoration: none;
    }

    .sign-in a:hover { text-decoration: underline; }

    @media (max-width: 450px) {
      .container { width: 90%; padding: 30px 20px; }
    }
  </style>
</head>
<body>

<div class="container">
  <div class="logo">QuestGEN</div>
  <h3 style="margin-bottom:20px;">Create Your Account</h3>

  <?php if ($error): ?>
    <div class="alert error"><?= $error ?></div>
  <?php elseif ($success): ?>
    <div class="alert success"><?= $success ?></div>
  <?php endif; ?>

  <form method="POST" autocomplete="off">
    <div class="form-group">
      <label for="fullname">Full Name</label>
      <input type="text" name="fullname" id="fullname" placeholder="Enter your full name" required>
    </div>

    <div class="form-group">
      <label for="email">Email Address</label>
      <input type="email" name="email" id="email" placeholder="Enter your email" required>
    </div>

    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" name="password" id="password" placeholder="Enter password" required>
      <i class="fas fa-eye password-toggle" onclick="togglePassword('password')"></i>
    </div>

    <div class="form-group">
      <label for="confirm_password">Confirm Password</label>
      <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm password" required>
      <i class="fas fa-eye password-toggle" onclick="togglePassword('confirm_password')"></i>
    </div>

    <button type="submit" class="sign-up-button">Sign Up</button>

    <div class="sign-in">
      Already have an account? <a href="login.php">Log in</a>
    </div>
  </form>
</div>

<script>
function togglePassword(id) {
  const input = document.getElementById(id);
  input.type = input.type === "password" ? "text" : "password";
}
</script>

</body>
</html>
