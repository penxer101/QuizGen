<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: Login.php");
  exit();
}

include 'connection.php';
$user_id = $_SESSION['user_id'];

$sql = "SELECT fullname, email, profile_pic FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $fullname = trim($_POST['fullname']);
  $email = trim($_POST['email']);
  $profile_pic = $user['profile_pic'];

  if (!empty($_FILES['profile_pic']['name'])) {
    $target_dir = "uploads/profile_pics/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    $target_file = $target_dir . uniqid() . "_" . basename($_FILES["profile_pic"]["name"]);
    move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file);
    $profile_pic = $target_file;
  }

  $update_sql = "UPDATE users SET fullname = ?, email = ?, profile_pic = ? WHERE id = ?";
  $stmt = $conn->prepare($update_sql);
  $stmt->bind_param("sssi", $fullname, $email, $profile_pic, $user_id);
  if ($stmt->execute()) {
    header("Location: Profile.php");
    exit();
  } else {
    $error = "Failed to update profile.";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Edit Profile - QuestGen</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary-color: #4a2c82;
      --primary-light: #5e3aa0;
      --accent: #4a90e2;
      --text-dark: #222;
      --text-light: #555;
      --bg-light: #f6f7fb;
      --card-bg: #fff;
      --border: #e4e7ec;
    }

    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      display: flex;
      background-color: var(--bg-light);
    }

    .content {
      flex: 1;
      display: flex;
      flex-direction: column;
      margin-left: var(--sidebar-width);
      transition: margin-left 0.25s ease;
    }

    body.sidebar-collapsed .content {
      margin-left: var(--sidebar-collapsed-width);
    }

    /* === HEADER === */
    .header {
      background-color: #fff;
      padding: 20px 32px;
      border-bottom: 1px solid var(--border);
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 10;
    }

    .vault-title {
      font-size: 22px;
      font-weight: 700;
      color: var(--primary-color);
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .vault-title i {
      color: var(--accent);
      font-size: 20px;
    }

    .header-buttons {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .btn-primary {
      background-color: var(--primary-color);
      color: #fff;
      border: none;
      padding: 10px 16px;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      background-color: var(--primary-light);
      transform: translateY(-2px);
      box-shadow: 0 3px 8px rgba(74, 44, 130, 0.3);
    }

    /* === MAIN CONTENT === */
    .main {
      padding: 40px;
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: flex-start;
    }

    .edit-container {
      background-color: var(--card-bg);
      padding: 40px 50px;
      border-radius: 10px;
      max-width: 650px;
      width: 100%;
      box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }

    h2 {
      color: var(--primary-color);
      margin-bottom: 24px;
      font-weight: 700;
      text-align: center;
    }

    .form-group {
      margin-bottom: 18px;
      display: flex;
      flex-direction: column;
    }

    label {
      font-weight: 600;
      margin-bottom: 6px;
      color: var(--text-dark);
    }

    input[type="text"],
    input[type="email"],
    input[type="file"] {
      padding: 10px 12px;
      border: 1px solid var(--border);
      border-radius: 8px;
      font-size: 14px;
      color: var(--text-dark);
      background: #fff;
      outline: none;
      transition: border-color 0.2s ease;
    }

    input:focus {
      border-color: var(--accent);
    }

    img {
      margin-top: 10px;
      border-radius: 50%;
      width: 100px;
      height: 100px;
      object-fit: cover;
      border: 2px solid var(--border);
    }

    .buttons {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin-top: 24px;
    }

    .btn-save {
      background-color: var(--primary-color);
      color: #fff;
      border: none;
      padding: 10px 18px;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .btn-save:hover {
      background-color: var(--primary-light);
      transform: translateY(-2px);
    }

    .btn-cancel {
      background-color: #fff;
      border: 1px solid var(--primary-color);
      color: var(--primary-color);
      padding: 10px 18px;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .btn-cancel:hover {
      background-color: #f9f9ff;
    }

  </style>
</head>
<body>
<?php include 'sidebar.php'; ?>

<div class="content">
  <div class="header">
    <div class="vault-title">
      <i class="fas fa-user-circle"></i> Edit Profile
    </div>
  </div>

  <div class="main">
    <div class="edit-container">
      <h2>Edit Your Profile</h2>
      <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
      <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
          <label for="profile_pic">Profile Picture</label>
          <input type="file" name="profile_pic" accept="image/*">
          <?php if ($user['profile_pic']): ?>
            <img src="<?php echo htmlspecialchars($user['profile_pic']); ?>">
          <?php endif; ?>
        </div>

        <div class="form-group">
          <label for="fullname">Full Name</label>
          <input type="text" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
        </div>

        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        </div>

        <div class="buttons">
          <button type="submit" class="btn-save">Save Changes</button>
          <button type="button" class="btn-cancel" onclick="window.location.href='Profile.php'">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
