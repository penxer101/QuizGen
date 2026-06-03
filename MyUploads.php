<?php
include "connection.php";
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
  <title>QuestGen - My Uploads</title>
  <style>
    * {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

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
      background-color: var(--primary);
      color: #fff;
      border: none;
      padding: 10px 16px;
      border-radius: 6px;
      font-size: 14px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      background-color: var(--primary-light);
      transform: translateY(-2px);
      box-shadow: 0 3px 8px rgba(46, 29, 66, 0.3);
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
      color: #222;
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
      background-color: #0288d1;
    }

    .main {
      padding: 40px;
      flex: 1;
      overflow-y: auto;
    }

    /* Upload Box */
    .upload-box {
      background: #fff;
      padding: 40px;
      border-radius: 12px;
      max-width: 990px;
      text-align: center;
      margin-bottom: 40px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      margin: 0 auto 40px;
    }

    .upload-box i {
      font-size: 42px;
      color: var(--primary);
      margin-bottom: 16px;
    }

    .upload-box input[type="file"],
    .upload-box input[type="text"],
    .upload-box textarea {
      display: block;
      width: 70%;
      margin: 10px auto;
      padding: 10px;
      border: 1px solid var(--border);
      border-radius: 8px;
      font-size: 14px;
      font-family: 'Poppins', sans-serif;
    }

    .upload-box textarea {
      resize: none;
      height: 80px;
    }

    .upload-box button {
      margin-top: 10px;
    }

    .module-list {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
      gap: 24px;
    }

    .module-card {
      background-color: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      overflow: hidden;
      transition: all 0.3s ease;
    }

    .module-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 8px 18px rgba(0,0,0,0.12);
    }

    .module-header {
      height: 70px;
      background: linear-gradient(to right, var(--primary-light), var(--accent));
    }

    .module-content {
      padding: 16px 18px;
    }

    .module-card h4 {
      margin: 0 0 10px;
      color: var(--primary);
      font-size: 16px;
      font-weight: 700;
    }

    .module-card p {
      font-size: 13.5px;
      color: #555;
      line-height: 1.4;
      margin-bottom: 10px;
    }

    .module-card a {
      display: inline-block;
      margin-top: 8px;
      font-size: 14px;
      color: var(--accent);
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s ease;
    }

    .module-card a:hover {
      color: var(--primary-light);
    }

    .empty-state {
      text-align: center;
      color: #777;
      font-size: 16px;
      margin-top: 60px;
    }
  </style>
</head>
<body>
  <?php include 'sidebar.php'; ?>

  <div class="content">
    <div class="header">
      <div class="vault-title">
        <i class="fas fa-upload"></i> My Uploads
      </div>
      <div class="header-buttons">
        <form class="search-bar" onsubmit="event.preventDefault(); fetchUploads();">
          <input type="text" id="searchInput" placeholder="Search modules...">
          <button type="submit"><i class="fas fa-search"></i></button>
        </form>
        <a href="Help.php"><button class="btn-primary"><i class="fas fa-circle-question"></i> Help</button></a>
      </div>
    </div>

    <div class="main">
      <div class="upload-box">
        <i class="fas fa-cloud-upload-alt"></i>
        <p>Upload your learning modules here (PDF & Docx)</p>
        <input type="file" id="fileInput">
        <input type="text" id="descInput" placeholder="Enter description (optional)">
        <textarea id="objInput" placeholder="Enter learning objectives (min. 60 characters)" required></textarea>
        <button class="btn-primary" onclick="uploadFile()">Upload</button>
      </div>

      <h3 style="margin-bottom: 20px; color: var(--primary); font-weight:700;">Uploaded Modules</h3>
      <div class="module-list" id="moduleList"></div>
    </div>
  </div>

 <script>
function truncateText(text, limit = 100) {
  if (!text) return '<em style="color:#999;">No content provided</em>';
  text = text.trim();
  if (text.length <= limit) return text;
  return `${text.substring(0, limit)}... <a href="#" class="see-more" data-full="${encodeURIComponent(text)}">See More</a>`;
}

function fetchUploads() {
  let query = document.getElementById('searchInput')?.value || '';
  fetch('fetch_uploads.php?search=' + encodeURIComponent(query))
    .then(res => res.json())
    .then(data => {
      let list = document.getElementById('moduleList');
      list.innerHTML = '';

      if (!Array.isArray(data) || data.length === 0) {
        list.innerHTML = '<p class="empty-state">No modules uploaded yet.</p>';
        return;
      }

      data.forEach(mod => {
        let desc = truncateText(mod.description);
        let obj = truncateText(mod.learning_objectives, 120); // slightly longer limit for objectives

        list.innerHTML += `
          <div class="module-card">
            <div class="module-header"></div>
            <div class="module-content">
              <h4>${mod.filename}</h4>
              <p><strong>Learning Objectives:</strong><br>${obj}</p>
              <p><strong>Description:</strong><br>${desc}</p>
              <a href="${mod.filepath}" target="_blank"><i class="fas fa-file"></i> View File</a>
            </div>
          </div>`;
      });

      attachSeeMoreListeners();
    });
}

function attachSeeMoreListeners() {
  document.querySelectorAll('.see-more').forEach(link => {
    link.addEventListener('click', e => {
      e.preventDefault();
      let fullText = decodeURIComponent(e.target.getAttribute('data-full'));
      let container = e.target.parentElement;
      container.innerHTML = `${fullText} <a href="#" class="see-less" data-short="${encodeURIComponent(fullText.substring(0, 100))}">See Less</a>`;
      attachSeeLessListeners();
    });
  });
}

function attachSeeLessListeners() {
  document.querySelectorAll('.see-less').forEach(link => {
    link.addEventListener('click', e => {
      e.preventDefault();
      let shortText = decodeURIComponent(e.target.getAttribute('data-short'));
      let container = e.target.parentElement;
      container.innerHTML = `${shortText}... <a href="#" class="see-more" data-full="${encodeURIComponent(container.textContent)}">See More</a>`;
      attachSeeMoreListeners();
    });
  });
}

function uploadFile() {
  let fileInput = document.getElementById('fileInput');
  let descInput = document.getElementById('descInput');
  let objInput = document.getElementById('objInput');

  let file = fileInput.files[0];
  let desc = descInput.value.trim();
  let objectives = objInput.value.trim();

  if (!file) { alert("Please choose a file first."); return; }
  if (objectives.length < 60) { alert("Learning objectives must be at least 60 characters long."); return; }

  let formData = new FormData();
  formData.append("file", file);
  formData.append("description", desc);
  formData.append("learning_objectives", objectives);

  fetch("upload.php", {
    method: "POST",
    body: formData
  })
  .then(res => res.text())
  .then(data => {
    if (data === "success") {
      alert("File uploaded successfully!");
      fileInput.value = "";
      descInput.value = "";
      objInput.value = "";
      fetchUploads();
    } else {
      alert("Upload failed: " + data);
    }
  });
}

fetchUploads();
</script>

</body>
</html>
