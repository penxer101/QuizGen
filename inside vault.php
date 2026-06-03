<?php
session_start();
include 'connection.php';

if (!isset($_GET['vault_id'])) {
    die("Vault not specified.");
}

$vault_id = intval($_GET['vault_id']);
$user_id = $_SESSION['user_id'];

$sql = "SELECT v.subject_name, v.course_no, v.description, v.learning_outcomes, v.created_at, COUNT(c.id) AS card_count
        FROM vaults v
        LEFT JOIN cards c ON v.id = c.vault_id
        WHERE v.id = ? AND v.user_id = ?
        GROUP BY v.id";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $vault_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$vault = $result->fetch_assoc();

if (!$vault) {
    die("Vault not found or you don’t have access.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Vault: <?php echo htmlspecialchars($vault['subject_name']); ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --sidebar-width: 260px;
      --sidebar-collapsed-width: 80px;
      --main-bg: #f9fafb;
      --text-dark: #111827;
      --primary: #2e1d42;
      --primary-hover: #452c63;
    }

    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      display: flex;
      background-color: var(--bg-light);
      transition: margin-left 0.3s ease;
    }

.content {
  flex: 1;
  display: flex;
  flex-direction: column;
  margin-left: var(--sidebar-width);
  transition: margin-left 0.25s ease;
  background-color: var(--main-bg);
  min-height: 100vh;
}


    /* Adjust when sidebar is collapsed */
    .sidebar.collapsed ~ .content {
      margin-left: 80px;
    }

.header {
  background-color: #fff;
  padding: 16px 32px;
  border-bottom: 1px solid #e5e7eb;
  display: flex;
  justify-content: space-between;
  align-items: center;
  position: sticky;
  top: 0;
  left: 0;
  right: 0;
  z-index: 10;
  height: 64px;
  box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
  border-radius: 0; /* no curve */
  margin: 0; /* no floating space */
}


    .vault-title {
      font-size: 20px;
      font-weight: 600;
    }

    .header-buttons button {
      margin-left: 10px;
    }

    .btn-primary, .btn-secondary, .btn {
      border: none;
      border-radius: 8px;
      padding: 10px 18px;
      font-size: 14px;
      cursor: pointer;
      font-weight: 500;
      transition: all 0.2s ease;
    }

    .btn-primary {
      background-color: var(--primary);
      color: #fff;
    }

    .btn-primary:hover {
      background-color: var(--primary-hover);
    }

    .btn-secondary {
      background-color: #fff;
      color: var(--primary);
      border: 1px solid var(--primary);
    }

    .btn-secondary:hover {
      background-color: #f3f4f6;
    }

    .vault-info {
      background: #fff;
      border-radius: 12px;
      padding: 30px 40px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.05);
      border-left: 5px solid #6a5acd;
      max-width: 900px;
      margin-left: 40px;
      margin-top: 20px;
    }

    .vault-info h2 {
      margin-top: 0;
      font-weight: 600;
      color: var(--text-dark);
    }

    .vault-info p {
      margin: 10px 0;
      line-height: 1.6;
      color: #374151;
    }

    .vault-info strong {
      color: #111827;
    }
  </style>
</head>
<body>
  <?php include 'sidebar.php'; ?>

  <div class="content">
    <div class="header">
      <div class="vault-title">
        <?php echo htmlspecialchars($vault['subject_name']); ?>
      </div>
      <div class="header-buttons">
        <button class="btn-primary" id="favorite-btn" data-id="<?php echo $vault_id; ?>">Favorite</button>
        <a href="help.php">
          <button class="btn-secondary">Help</button>
        </a>
      </div>
    </div>

    <div class="vault-info">
      <h2>Subject Name: <?php echo htmlspecialchars($vault['subject_name']); ?></h2>
      <p><strong>Course No.:</strong> <?php echo htmlspecialchars($vault['course_no']); ?></p>
      <p><strong>Description:</strong> <?php echo htmlspecialchars($vault['description']); ?></p>
      <p><strong>Learning Outcomes:</strong><br> <?php echo nl2br(htmlspecialchars($vault['learning_outcomes'])); ?></p>
      <p><strong>Total Cards:</strong> <?php echo $vault['card_count']; ?></p>
      <p><strong>Created On:</strong> <?php echo date("F d, Y", strtotime($vault['created_at'])); ?></p>
      
      <a href="ViewQuiz.php?vault_id=<?php echo $vault_id; ?>"><button class="btn-primary">View</button></a>
      <a href="Print.php?vault_id=<?php echo $vault_id; ?>"><button class="btn-secondary">Print</button></a>
    </div>
  </div>

  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const favBtn = document.getElementById("favorite-btn");
      if (favBtn) {
        favBtn.addEventListener("click", function() {
          const vaultId = this.getAttribute("data-id");
          if (confirm("Add this vault to favorites?")) {
            window.location.href = "favorite_action.php?vault_id=" + vaultId;
          }
        });
      }
    });
  </script>
</body>
</html>
