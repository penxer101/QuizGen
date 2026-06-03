<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: Login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <title>QuestGen Favorites</title>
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

    .content {
      flex: 1;
      display: flex;
      flex-direction: column;
      margin-left: 250px;
      transition: margin-left 0.3s ease;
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

    .search-bar {
      display: flex;
      align-items: center;
      background-color: #fff;
      border: 1px solid var(--border);
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .search-bar input {
      border: none;
      outline: none;
      padding: 8px 12px;
      width: 160px;
      font-size: 14px;
      color: var(--text-dark);
    }

    .search-bar button {
      background-color: var(--accent);
      color: #fff;
      border: none;
      padding: 8px 12px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .search-bar button:hover {
      background-color: #357dd0;
    }

    .main {
      padding: 40px;
      flex: 1;
      overflow-y: auto;
    }

    .card-container {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
      gap: 24px;
    }

    .card {
      background-color: var(--card-bg);
      position: relative;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.06);
      overflow: hidden;
      transition: all 0.3s ease;
    }

    .card:hover {
      transform: translateY(-4px);
      box-shadow: 0 8px 18px rgba(0,0,0,0.1);
    }

    .card-header {
      height: 80px;
      background: linear-gradient(to right, var(--primary-light), var(--accent));
    }

    .card-content {
      padding: 16px 18px;
    }

    .card-title {
      font-weight: 700;
      font-size: 16px;
      color: var(--text-dark);
      margin-bottom: 6px;
    }

    .card-desc {
      font-size: 13.5px;
      color: var(--text-light);
      margin-bottom: 10px;
      line-height: 1.4;
    }

    .see-more {
      display: inline-block;
      color: var(--accent);
      font-weight: 600;
      font-size: 13px;
      margin-top: 6px;
      cursor: pointer;
      text-decoration: none;
    }

    .see-more:hover {
      text-decoration: underline;
    }

    .card-meta {
      font-size: 12px;
      color: #777;
      border-top: 1px solid #eee;
      padding-top: 8px;
    }

    .card-options {
      position: absolute;
      top: 10px;
      right: 10px;
    }

    .menu {
      position: relative;
      display: inline-block;
    }

    .menu-btn {
      background: none;
      border: none;
      cursor: pointer;
      font-size: 18px;
      color: #fff;
      transition: transform 0.2s;
    }

    .menu-btn:hover {
      transform: rotate(90deg);
    }

    .menu-content {
      display: none;
      position: absolute;
      right: 0;
      background-color: white;
      min-width: 120px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.15);
      border-radius: 6px;
      overflow: hidden;
      z-index: 1;
    }

    .menu-content a {
      display: block;
      padding: 10px 12px;
      text-decoration: none;
      color: var(--text-dark);
      font-size: 14px;
      transition: all 0.2s;
    }

    .menu-content a:hover {
      background-color: var(--bg-light);
      color: var(--primary-color);
    }

    .card:hover .menu-content {
      display: block;
    }

    .empty-state {
      text-align: center;
      margin-top: 60px;
      color: var(--text-light);
      font-size: 16px;
    }
  </style>
</head>
<body>
<?php include 'sidebar.php'; ?>

<div class="content">
  <div class="header">
    <div class="vault-title">
      <i class="fas fa-heart"></i> My Favorites
    </div>

    <div class="header-buttons">
      <form method="GET" class="search-bar">
        <input type="text" name="search" placeholder="Search vaults..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
        <button type="submit"><i class="fas fa-search"></i></button>
      </form>

      <a href="Help.php">
        <button class="btn-primary"><i class="fas fa-circle-question"></i> Help</button>
      </a>
    </div>
  </div>

  <div class="main">
    <div class="card-container">
      <?php
      include 'connection.php';
      $user_id = $_SESSION['user_id'];
      $search_raw = isset($_GET['search']) ? $_GET['search'] : '';
      $search = "%" . $search_raw . "%";

      $sql = "SELECT v.id, v.subject_name, v.description, v.created_at, 
              COUNT(c.id) AS card_count
              FROM favorites f
              JOIN vaults v ON f.vault_id = v.id
              LEFT JOIN cards c ON v.id = c.vault_id
              WHERE f.user_id = ? AND (v.subject_name LIKE ? OR v.description LIKE ?)
              GROUP BY v.id
              ORDER BY v.created_at DESC";

      $stmt = $conn->prepare($sql);
      $stmt->bind_param("iss", $user_id, $search, $search);
      $stmt->execute();
      $result = $stmt->get_result();

      if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              $desc = $row['description'] ?: 'No description available.';
              ?>
              <div class="card">
                <div class="card-options">
                  <div class="menu">
                    <button class="menu-btn"><i class="fas fa-ellipsis-v"></i></button>
                    <div class="menu-content">
                      <a href="inside vault.php?vault_id=<?php echo $row['id']; ?>">Open</a>
                      <a href="remove_favorite.php?vault_id=<?php echo $row['id']; ?>" onclick="return confirm('Remove this vault from favorites?');">Remove Favorite</a>
                    </div>
                  </div>
                </div>

                <div class="card-header"></div>
                <div class="card-content">
                  <a href="inside vault.php?vault_id=<?php echo $row['id']; ?>" style="text-decoration: none; color: inherit;">
                    <div class="card-title"><?php echo htmlspecialchars($row['subject_name']); ?></div>
                  </a>
                  
                  <div class="card-desc">
                    <?php 
                      if(strlen($desc) > 80) {
                          echo '<span class="short">'.htmlspecialchars(substr($desc, 0, 80)).'...</span>';
                          echo '<span class="full" style="display:none;">'.htmlspecialchars($desc).'</span>';
                          echo '<a href="#" class="see-more">See More</a>';
                      } else {
                          echo htmlspecialchars($desc);
                      }
                    ?>
                  </div>

                  <div class="card-meta">
                    <?php echo date("F d, Y", strtotime($row['created_at'])); ?>
                  </div>
                </div>
              </div>
              <?php
          }
      } else {
          echo "<p class='empty-state'>No favorites yet. Mark a vault as favorite!</p>";
      }
      ?>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
  document.querySelectorAll(".see-more").forEach(link => {
    link.addEventListener("click", function(e) {
      e.preventDefault();
      const cardDesc = this.parentElement;
      const shortText = cardDesc.querySelector(".short");
      const fullText = cardDesc.querySelector(".full");
      
      if (shortText.style.display === "none") {
        shortText.style.display = "inline";
        fullText.style.display = "none";
        this.textContent = "See More";
      } else {
        shortText.style.display = "none";
        fullText.style.display = "inline";
        this.textContent = "See Less";
      }
    });
  });
});
</script>
</body>
</html>
