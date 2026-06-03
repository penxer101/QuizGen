<!-- sidebar.php -->
<style>
  :root{
    --sidebar-width: 250px;
    --sidebar-collapsed-width: 80px;
  }
  @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
  @import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css');

  /* reset */
  *, *::before, *::after { box-sizing: border-box; }
  html,body { height: 100%; margin: 0; padding: 0; }

  .sidebar {
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;
    background: #ffffff;
    border-right: 1px solid #e4e7ec;
    box-shadow: 4px 0 20px rgba(0,0,0,0.05);
    width: var(--sidebar-width);
    transition: width 0.25s ease;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    z-index: 1000;
  }

  .sidebar.collapsed { width: var(--sidebar-collapsed-width); }

  .toggle-btn {
    position: absolute;
    top: 18px;
    right: -18px;
    background: #fff;
    border: 1px solid #e4e7ec;
    padding: 8px 10px;
    border-radius: 10px;
    cursor: pointer;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    transition: background 0.2s ease;
    z-index: 1100;
  }
  .toggle-btn i { font-size: 18px; color: #333; }
  .toggle-btn:hover { background: #f7f9fb; }

  .logo { display:flex; align-items:center; gap:10px; padding:16px 18px; }
  .logo img { width:38px; height:38px; border-radius:8px; object-fit:cover; }
  .logo span { font-size:20px; font-weight:700; color:#222; }

  .sidebar.collapsed .logo span { display: none; }

  .nav-links { display:flex; flex-direction:column; gap:6px; margin-top:20px; padding:0 10px; }
  .nav-links a { display:flex; align-items:center; gap:12px; padding:10px 14px; text-decoration:none; color:#444; font-weight:500; border-radius:8px; transition: all .18s ease; }
  .nav-links a i { width:22px; text-align:center; color:#777; font-size:18px; }
  .nav-links a:hover, .nav-links a.active { background:#f3f5f8; color:#000; }

  .sidebar.collapsed .nav-links a span { display: none; }

  .sidebar-buttons { margin-top:25px; display:flex; flex-direction:column; gap:10px; padding:0 10px; }
  .sidebar-buttons button { width:100%; padding:12px 16px; font-size:15px; font-weight:600; border-radius:8px; border:none; cursor:pointer; }
  .sidebtn-primary { background:#4a90e2; color:#fff; }
  .sidebtn-secondary { background:#f6f8fa; color:#222; border:1px solid #e0e4ea; }

  .sidebar.collapsed .sidebar-buttons button { text-indent:-9999px; position:relative; }
  .sidebar.collapsed .sidebar-buttons button::before {
    content: attr(data-icon);
    position:absolute; left:50%; top:50%; transform:translate(-50%,-50%);
    text-indent:0; font-size:16px; color:#333;
  }

  .sidebar-footer { border-top:1px solid #f0f2f5; padding:10px; }
  .logout { display:flex; align-items:center; gap:10px; font-size:15px; font-weight:500; color:#d9534f; padding:10px 14px; border-radius:8px; cursor:pointer; }
  .sidebar.collapsed .logout span { display:none; }

  /* ✅ Add this block at the very bottom */
  .sidebar .nav-item.active {
    background-color: #f3f4f6;
    font-weight: 600;
    color: #111827;
    border-radius: 8px;
  }

  .sidebar .nav-item.active i {
    color: #111827;
  }
</style>


<div class="sidebar" id="sidebar">
  <div>
    <div class="logo">
      <img src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEj02Zpl1OWegG1HxCylxfK25TSFxoxkXOUFCcZ0P_GfXaMxXHmGvYCXN6rRKlpjJkgOlySkyt_On6Bpi7wTT0mKTspyQplORdY228hxuINiPQ6zP2CahBef-FxDBvqBPeKoFg6Y9DCEFpjJn9-xue8erWULzfxIWiU7vzpJ-VV2z29F2HXJZ1KR7U27PSc/w388-h309/Screenshot%202025-10-28%20210629.png" alt="QuestGen Logo">
      <span>QuizGen</span>
    </div>

    <button class="toggle-btn" id="toggleBtn"><i class="fas fa-bars"></i></button>

    <nav class="nav-links">
      <a href="dashboard.php" ><i class="fas fa-home"></i><span>Dashboard</span></a>
      <a href="Vault.php"><i class="fas fa-database"></i><span>My Vault</span></a>
      <a href="Favorite.php"><i class="fas fa-heart"></i><span>My Favorites</span></a>
      <a href="MyUploads.php"><i class="fas fa-upload"></i><span>My Uploads</span></a>
      <a href="Profile.php"><i class="fas fa-user"></i><span>My Profile</span></a>
      <a href="Help.php"><i class="fas fa-circle-question"></i><span>Help Center</span></a>
    </nav>

    <div class="sidebar-buttons">
      <a href="Create Vault.php"><button class="sidebtn-primary" data-icon="+">+ Create Vault</button></a>
      <a href="add.php"><button class="sidebtn-secondary" data-icon="⚡">⚡ Generate Questions</button></a>
    </div>
  </div>

  <div class="sidebar-footer">
    <a href="index.php" style="text-decoration:none;">
      <div class="logout"><i class="fas fa-sign-out-alt"></i><span>Logout</span></div>
    </a>
  </div>
</div>

<script>
  (function(){
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('toggleBtn');

    // restore previous state
    if (localStorage.getItem('sidebar-collapsed') === 'true') {
      sidebar.classList.add('collapsed');
      document.body.classList.add('sidebar-collapsed');
    }

    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('collapsed');
      document.body.classList.toggle('sidebar-collapsed');
      localStorage.setItem('sidebar-collapsed', sidebar.classList.contains('collapsed'));
    });
  })();
</script>
