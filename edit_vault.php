<?php
session_start();
include 'connection.php'; 

if (!isset($_SESSION['user_id'])) {
    header("Location: Login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: Vault.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$vault_id = intval($_GET['id']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $subject = $_POST['subject'];
    $course_no = $_POST['course_no'];
    $description = $_POST['description'];
    $learning_outcomes = $_POST['learning_outcomes'];

    $sql = "UPDATE vaults 
            SET subject_name = ?, course_no = ?, description = ?, learning_outcomes = ? 
            WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssii", $subject, $course_no, $description, $learning_outcomes, $vault_id, $user_id);

    if ($stmt->execute()) {
        header("Location: Vault.php"); 
        exit();
    } else {
        $error = "Error updating vault: " . $conn->error;
    }
}

$sql = "SELECT subject_name, course_no, description, learning_outcomes 
        FROM vaults 
        WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $vault_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Vault not found.";
    exit();
}

$vault = $result->fetch_assoc();
?>

<html>
<head>
  <meta charset="UTF-8" />  
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <title>Edit Vault</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      display: flex;
      background-color: #f4f4f4;
    }
    .sidebar {
      width: 260px;
      background-color: #2e1d42;
      color: #fff;
      display: flex;
      flex-direction: column;
      height: 100vh;
      padding: 30px 20px;
      position: fixed;
      top: 0; left: 0;
    }
    .logo {
      display: flex; 
      align-items: center; 
      gap: 10px;
      font-size: 32px; 
      font-weight: 700;
      margin-bottom: 20%;
      color: #fff;
    }
    .logo-img {
      width: 36px; 
      height: 36px; 
      border-radius: 50%;
    }
    .nav-links {
      display: flex; 
      flex-direction: column; 
      gap: 20px;
    }
    .nav-links a {
      display: flex; 
      align-items: center; 
      gap: 12px;
      color: #cfcfe1; 
      text-decoration: none;
      font-size: 19px; 
      padding: 10px 15px;
      border-radius: 8px;
    }
    .nav-links a:hover { 
      background: #452c63; 
      color: #fff; 
    }

    .logout {
      display: flex; align-items: center; gap: 12px;
      margin-top: 20%;
      color: #ff7a7a; cursor: pointer;
      padding: 10px 15px; border-radius: 8px;
    }
    .logout:hover { background: #5a2b49; color: #fff; }
    .content {
      flex: 1; margin-left: 300px; display: flex; flex-direction: column;
    }
    .header {
      background: #fff; padding: 20px 40px;
      border-bottom: 1px solid #ddd;
      display: flex; justify-content: space-between; align-items: center;
    }
    .vault-title { font-size: 20px; font-weight: bold; }
    .btn-primary {
      background: #2e1d42; color: #fff;
      border: none; padding: 10px 16px;
      border-radius: 4px; cursor: pointer;
    }
    .btn-secondary {
      background: #fff; color: #2e1d42;
      border: 1px solid #2e1d42;
      padding: 10px 16px; border-radius: 4px; cursor: pointer;
    }
    .main {
      padding: 40px; flex: 1; overflow-y: auto;
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <div class="logo">
      <img src="https://th.bing.com/th/id/R.9651cd6cc10b7280195b031a8ecf9f6e?rik=ErmXJzeowODC%2bw&riu=http%3a%2f%2ficons.iconarchive.com%2ficons%2fcustom-icon-design%2fflatastic-1%2f512%2fsearch-icon.png&ehk=BNG%2bWbj1zOYSWvEXlzW9IQYtJyqrd2iA2Al85mMPaW8%3d&risl=&pid=ImgRaw&r=0" class="logo-img">
      <span>QuestGen</span>
    </div>
    <nav class="nav-links">
      <a href="Vault.php"><i class="fas fa-vault"></i> My Vault</a>
      <a href="Favorite.php"><i class="fas fa-heart"></i> My Favorite</a>
      <a href="MyUploads.php"><i class="fas fa-upload"></i> My Uploads</a>
      <a href="Profile.php"><i class="fas fa-user"></i> My Profile</a>
    </nav>
    <a href="index.php"><div class="logout"><i class="fas fa-sign-out-alt"></i> Logout</div></a>
  </div>

  <div class="content">
    <div class="header">
      <div class="vault-title">Edit Vault</div>
      <div class="header-buttons">
        <a href="add.php"><button class="btn-primary">Generate Questions</button></a>
        <a href="Create Vault.php"><button class="btn-secondary">Help</button></a>
      </div>
    </div>

    <div class="main">
      <div style="background: white; padding: 30px; border-radius: 10px; max-width: 870px; margin: 40px auto; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        <h3 style="margin-bottom: 20px; color: #2e1d42;">Update Vault</h3>

        <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

        <form method="POST" style="display: flex; flex-direction: column; gap: 20px;">

          <div>
            <label style="font-weight: bold;">Course No.:</label>
            <input type="text" name="course_no" value="<?php echo htmlspecialchars($vault['course_no']); ?>" required
                   style="padding: 10px; border-radius: 6px; border: 1px solid #ccc;">
          </div>

          <div>
            <label style="font-weight: bold;">Learning Objectives / Outcomes:</label>
            <textarea name="learning_outcomes" rows="5" 
                      style="padding: 10px; border-radius: 6px; border: 1px solid #ccc;"><?php echo htmlspecialchars($vault['learning_outcomes']); ?></textarea>
          </div>

          <div>
            <label style="font-weight: bold;">Subject Title:</label>
            <input type="text" name="subject" value="<?php echo htmlspecialchars($vault['subject_name']); ?>" required
                   style="padding: 10px; border-radius: 6px; border: 1px solid #ccc;">
          </div>

          <div>
            <label style="font-weight: bold;">Description:</label>
            <textarea name="description" rows="4"
                      style="padding: 10px; border-radius: 6px; border: 1px solid #ccc;"><?php echo htmlspecialchars($vault['description']); ?></textarea>
          </div>

          <button type="submit" 
                  style="background-color: #2e1d42; color: white; padding: 12px 20px; border: none; border-radius: 6px; font-size: 16px; cursor: pointer;">
            Save Changes
          </button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
