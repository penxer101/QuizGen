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

// Fetch stats
function fetchCount($conn, $query, $user_id) {
  $stmt = $conn->prepare($query);
  $stmt->bind_param("i", $user_id);
  $stmt->execute();
  $result = $stmt->get_result()->fetch_assoc();
  return $result[array_key_first($result)];
}

$total_vaults = fetchCount($conn, "SELECT COUNT(*) as c FROM vaults WHERE user_id = ?", $user_id);
$total_fav = fetchCount($conn, "SELECT COUNT(*) as c FROM favorites WHERE user_id = ?", $user_id);
$total_modules = fetchCount($conn, "SELECT COUNT(*) as c FROM modules WHERE user_id = ?", $user_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard | QuestGen</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>


  <style>
    :root {
      --primary: #4a2c82;
      --secondary: #6c4eb5;
      --bg: #f6f7fb;
      --card-bg: #ffffff;
      --border: #e3e5ea;
      --text-dark: #2e1d42;
    }

    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background: var(--bg);
      display: flex;
    }

    .sidebar.collapsed ~ .content {
      margin-left: 80px;
    }

    .content {
      flex: 1;
      display: flex;
      flex-direction: column;
      margin-left: 250px;
      transition: margin-left 0.3s ease;
      min-height: 100vh;
    }

    .header {
      background: var(--card-bg);
      padding: 18px 32px;
      border-bottom: 1px solid var(--border);
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 10;
    }

    .header-title {
      font-size: 22px;
      font-weight: 600;
      color: var(--primary);
    }

    .main {
      padding: 40px;
      display: flex;
      flex-direction: column;
      gap: 25px;
    }

    /* STAT CARDS */
    .stats-row {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }

    .stat-card {
      flex: 1;
      min-width: 200px;
      background: var(--card-bg);
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.04);
      text-align: center;
      border: 1px solid var(--border);
    }

    .stat-card h4 {
      color: var(--secondary);
      font-weight: 600;
      margin-bottom: 8px;
    }

    .stat-card span {
      font-size: 28px;
      font-weight: 700;
      color: var(--text-dark);
    }

    /* CHARTS GRID */
    .charts-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
      gap: 25px;
    }

    .chart-card {
      background: var(--card-bg);
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.05);
      border: 1px solid var(--border);
    }

    .chart-title {
      font-weight: 600;
      margin-bottom: 12px;
      color: var(--text-dark);
    }

    /* Vault Selector */
    .vault-selector {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 15px;
    }

    .vault-selector label {
      font-weight: 600;
      color: var(--primary);
    }

    .vault-selector select {
      padding: 8px 14px;
      border-radius: 8px;
      border: 1px solid var(--border);
      font-family: 'Inter', sans-serif;
      font-size: 15px;
    }

    .placeholder {
      text-align: center;
      color: #888;
      font-size: 14px;
      margin: 20px 0;
    }

    canvas {
      width: 100% !important;
      height: 300px !important;
    }

  </style>
</head>
<body>
  <?php include 'sidebar.php'; ?>

  <div class="content">
    <div class="header">
      <div class="header-title"> QuizGen Dashboard</div>
    </div>

    <div class="main">
      <div class="stats-row">
        <div class="stat-card">
          <h4>Vaults</h4>
          <span><?= $total_vaults; ?></span>
        </div>
        <div class="stat-card">
          <h4>Favorites</h4>
          <span><?= $total_fav; ?></span>
        </div>
        <div class="stat-card">
          <h4>Uploads</h4>
          <span><?= $total_modules; ?></span>
        </div>
      </div>

      <div class="charts-grid">
        <!-- Vaults Over Time -->
        <div class="chart-card">
          <div class="chart-title">Vaults Over Time</div>
          <canvas id="vaultTrend"></canvas>
        </div>

        <!-- Module Upload Growth -->
        <div class="chart-card">
          <div class="chart-title">Module Upload Growth</div>
          <canvas id="uploadChart"></canvas>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Vaults Over Time
    new Chart(document.getElementById("vaultTrend"), {
      type: 'line',
      data: {
        labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul"],
        datasets: [{
          label: "Vaults Created",
          data: [5, 9, 12, 15, 20, 25, 30],
          borderColor: "#4a2c82",
          backgroundColor: "rgba(74,44,130,0.08)",
          tension: 0.4,
          fill: true
        }]
      },
      options: { responsive: true, plugins: { legend: { display: false } } }
    });

    // Module Upload Growth
    new Chart(document.getElementById("uploadChart"), {
      type: 'bar',
      data: {
        labels: ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
        datasets: [{
          label: "Uploads",
          data: [3, 5, 4, 7, 2, 6, 8],
          backgroundColor: "#4a2c82",
          borderRadius: 6
        }]
      },
      options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });

  </script>
</body>
</html>
