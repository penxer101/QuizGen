<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: Login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $subject = $_POST['subject'];
    $course_no = $_POST['course_no'];
    $description = $_POST['description'];
    $learning_outcomes = $_POST['learning_outcomes'];
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO vaults (user_id, subject_name, course_no, description, learning_outcomes) 
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issss", $user_id, $subject, $course_no, $description, $learning_outcomes);

    if ($stmt->execute()) {
        header("Location: Vault.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />  
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <title>Create Vault</title>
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
      margin-left: 250px;
      min-height: 100vh;
    }

    .sidebar.collapsed ~ .content {
      margin-left: 80px;
    }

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

    .main {
      padding: 40px;
      flex: 1;
      overflow-y: auto;
    }

    .form-container {
      background: var(--card-bg);
      padding: 40px;
      border-radius: 12px;
      max-width: 1000px;
      margin: 0 auto;
      box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }

    .form-container h3 {
      color: var(--primary-color);
      font-size: 20px;
      margin-bottom: 25px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      margin-bottom: 18px;
    }

    .form-group label {
      font-weight: 600;
      color: var(--text-dark);
      margin-bottom: 6px;
    }

    .form-group input,
    .form-group textarea {
      padding: 10px 12px;
      border: 1px solid var(--border);
      border-radius: 8px;
      font-size: 14px;
      font-family: 'Inter', sans-serif;
      resize: none;
      transition: border-color 0.2s ease;
    }

    .form-group input:focus,
    .form-group textarea:focus {
      border-color: var(--accent);
      outline: none;
    }

    .submit-btn {
      background-color: var(--primary-color);
      color: #fff;
      border: none;
      padding: 12px 20px;
      border-radius: 8px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .submit-btn:hover {
      background-color: var(--primary-light);
      transform: translateY(-2px);
      box-shadow: 0 3px 8px rgba(74, 44, 130, 0.3);
    }
  </style>
</head>
<body>
  <?php include 'sidebar.php'; ?>

  <div class="content">
    <div class="header">
      <div class="vault-title">
        <i class="fas fa-folder-plus"></i> Create Vault
      </div>

      <div class="header-buttons">
        <a href="Help.php">
          <button class="btn-primary"><i class="fas fa-circle-question"></i> Help</button>
        </a>
      </div>
    </div>

    <div class="main">
      <div class="form-container">
        <h3>Create a New Vault</h3>
        <form method="POST" action="">
          <div class="form-group">
            <label for="course-no">Course No.:</label>
            <input type="text" id="course-no" name="course_no" placeholder="e.g., MATH101" required>
          </div>

          <div class="form-group">
            <label for="vault-title">Subject Title:</label>
            <input type="text" id="vault-title" name="subject" placeholder="e.g., College Algebra" required>
          </div>

          <div class="form-group">
            <label for="vault-description">Description:</label>
            <textarea id="vault-description" name="description" rows="4" placeholder="Enter a short description about this vault..."></textarea>
          </div>

          <div class="form-group">
            <label for="learning-outcomes">Learning Objectives / Outcomes:</label>
            <textarea id="learning-outcomes" name="learning_outcomes" rows="5" placeholder="Enter the intended learning outcomes..."></textarea>
          </div>

          <button type="submit" class="submit-btn">
            <i class="fas fa-plus-circle"></i> Create Vault
          </button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
