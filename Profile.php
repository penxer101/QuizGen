<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: Login.php");
    exit();
}

include "connection.php";
$user_id = $_SESSION['user_id'];

// Fetch user info
$sql = "SELECT fullname, email, profile_pic, created_at FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Count vaults
$sql_vaults = "SELECT COUNT(*) as total_vaults FROM vaults WHERE user_id = ?";
$stmt = $conn->prepare($sql_vaults);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$total_vaults = $stmt->get_result()->fetch_assoc()['total_vaults'];

// Count favorites
$sql_fav = "SELECT COUNT(*) as total_fav FROM favorites WHERE user_id = ?";
$stmt = $conn->prepare($sql_fav);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$total_fav = $stmt->get_result()->fetch_assoc()['total_fav'];

// Count uploads
$sql_modules = "SELECT COUNT(*) as total_modules FROM modules WHERE user_id = ?";
$stmt = $conn->prepare($sql_modules);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$total_modules = $stmt->get_result()->fetch_assoc()['total_modules'];

// Fetch recent vaults
$sql_recent = "SELECT course_no, subject_name FROM vaults WHERE user_id = ? ORDER BY created_at DESC LIMIT 5";
$stmt = $conn->prepare($sql_recent);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$recent_vaults = $stmt->get_result();
?>

<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>My Profile | QuestGen Vault</title>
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
      transition: margin-left 0.3s ease;
    }
    

    /* === CONTENT AREA === */
    .content {
      flex: 1;
      display: flex;
      flex-direction: column;
      margin-left: 250px;
      transition: margin-left 0.3s ease;
      min-height: 100vh;
    }

    /* Adjust when sidebar is collapsed */
    .sidebar.collapsed ~ .content {
      margin-left: 80px;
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
      color: #2e1d42;
    }

    .vault-title i {
      color: var(--accent);
      font-size: 20px;
    }

    .header-buttons button {
      margin-left: 10px;
      border: none;
      border-radius: 6px;
      padding: 10px 16px;
      cursor: pointer;
      font-size: 14px;
      transition: all 0.2s ease;
    }

    .btn-primary {
      background-color: var(--primary);
      color: #fff;
    }
    .btn-primary:hover {
      background-color: #452c63;
    }

    .btn-secondary {
      background-color: #fff;
      color: var(--primary);
      border: 1px solid var(--primary);
    }
    .btn-secondary:hover {
      background-color: #f2eef7;
    }

    .main {
      padding: 40px;
      flex: 1;
      overflow-y: auto;
    }

    .profile-container {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      max-width: 1000px;
      margin: 0 auto;
      padding: 9px;
    }

    .profile-header {
      background: linear-gradient(to right, #4a2c82, #fff);
      padding: 40px 30px;
      display: flex;
      align-items: center;
      color: #fff;
    }

    .profile-picture {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid var(--primary);
      margin-right: 30px;
    }

    .profile-info h2 {
      font-size: 24px;
      margin-bottom: 6px;
      color: var(--primary);
      color: #fffdfdff;
    }

    .profile-info p {
      color: #fffdfdff;
      font-size: 15px;
      margin-bottom: 5px;
    }

    .edit-profile-btn {
      margin-top: 10px;
      padding: 8px 16px;
      background-color: var(--primary);
      color: #fff;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 14px;
    }

    .edit-profile-btn:hover {
      background-color: #452c63;
    }

    .profile-details {
      margin-top: 20px;
    }

    .stat-card {
      display: inline-block;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      padding: 20px;
      width: 250px;
      margin: 10px;
      text-align: center;
    }

    .stat-card h4 {
      color: var(--primary);
      margin-bottom: 8px;
    }

    .stat-card span {
      font-weight: bold;
      font-size: 20px;
    }

    .recent-list {
      margin-top: 25px;
    }

    .recent-list ul {
      list-style: none;
      margin-top: 10px;
    }

    .recent-list li {
      background: #fafafa;
      border-left: 4px solid var(--accent);
      padding: 10px 15px;
      border-radius: 6px;
      margin-bottom: 8px;
      font-size: 15px;
    }
  </style>
</head>
<body>
  <?php include 'sidebar.php'; ?>

  <div class="content">
    <div class="header">
      <div class="vault-title"><i class="fas fa-user"></i>My Profile</div>
      <div class="header-buttons">
        <a href="add.php"><button class="btn-primary">Generate Questions</button></a>
      </div>
    </div>

    <div class="main">
      <div class="profile-container">
        <div class="profile-header">
          <img src="<?php echo !empty($user['profile_pic']) ? htmlspecialchars($user['profile_pic']) : 'default.png'; ?>" 
               alt="Profile Picture" class="profile-picture">
          <div class="profile-info">
            <h2><?php echo htmlspecialchars($user['fullname']); ?></h2>
            <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
            <p>Joined: <?php echo date("F d, Y", strtotime($user['created_at'])); ?></p>
            <a href="edit_profile.php"><button class="edit-profile-btn">Edit Profile</button></a>
          </div>
        </div>

        <div class="profile-details">
          <div class="stat-card">
            <h4>Vaults Created</h4>
            <span><?php echo $total_vaults; ?></span>
          </div>
          <div class="stat-card">
            <h4>Favorites</h4>
            <span><?php echo $total_fav; ?></span>
          </div>
          <div class="stat-card">
            <h4>Uploads</h4>
            <span><?php echo $total_modules; ?></span>
          </div>

          <div class="recent-list">
            <h3>Recent Vaults</h3>
            <ul>
              <?php while($row = $recent_vaults->fetch_assoc()): ?>
                <li><?php echo htmlspecialchars($row['course_no']); ?> - <?php echo htmlspecialchars($row['subject_name']); ?></li>
              <?php endwhile; ?>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
