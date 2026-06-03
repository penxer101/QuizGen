<?php
session_start();
include 'connection.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: Login.php");
    exit();
}

// Fetch vaults
$vaults = [];
$res = $conn->query("SELECT id, subject_name FROM vaults");
if ($res) while ($row = $res->fetch_assoc()) $vaults[] = $row;

// Fetch modules
$modules = [];
$res = $conn->query("SELECT id, filename FROM modules");
if ($res) while ($row = $res->fetch_assoc()) $modules[] = $row;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />  
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<title>Generate Questions | QuestGen</title>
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

/* Header */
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

.page-title {
  font-size: 22px;
  font-weight: 700;
  color: var(--primary-color);
  display: flex;
  align-items: center;
  gap: 8px;
}

.page-title i {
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

/* Main */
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
.form-group textarea,
.form-group select {
  padding: 10px 12px;
  border: 1px solid var(--border);
  border-radius: 8px;
  font-size: 14px;
  font-family: 'Inter', sans-serif;
  transition: border-color 0.2s ease;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
  border-color: var(--accent);
  outline: none;
}

.counter {
  display: flex;
  gap: 10px;
  align-items: center;
}

.counter button {
  width: 30px;
  height: 30px;
  border-radius: 50%;
  border: none;
  background: var(--primary-color);
  color: #fff;
  font-size: 16px;
  cursor: pointer;
}
.counter button:hover {
  background: var(--primary-light);
}

.counter input {
  width: 50px;
  text-align: center;
  border: 1px solid var(--border);
  border-radius: 6px;
  padding: 5px;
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

.exam-set {
  display: flex;
  gap: 20px;
  margin: 15px 0;
  flex-wrap: wrap;
}

.exam-set label {
  font-weight: 500;
  cursor: pointer;
}
.question-type-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 8px 12px;
  border-bottom: 1px solid var(--border);
  margin-bottom: 8px;
}

.question-type-row:last-child {
  border-bottom: none;
}

.question-type-row span {
  font-weight: 500;
  color: var(--text-dark);
}

.question-type-counter {
  display: flex;
  gap: 6px;
  align-items: center;
}

.question-type-counter button {
  width: 28px;
  height: 28px;
  border-radius: 50%;
  border: 1px solid var(--border);
  background: #fff;
  color: var(--primary-color);
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease;
}

.question-type-counter button:hover {
  background: var(--primary-color);
  color: #fff;
}

.question-type-counter input {
  width: 50px;
  text-align: center;
  border: 1px solid var(--border);
  border-radius: 6px;
  padding: 4px;
}

</style>
</head>
<body>
  <?php include 'sidebar.php'; ?>

  <div class="content">
    <div class="header">
      <div class="page-title"><i class="fas fa-question-circle"></i> Generate Questions</div>
      <div class="header-buttons">
        <a href="Help.php"><button class="btn-primary"><i class="fas fa-circle-question"></i> Help</button></a>
      </div>
    </div>

    <div class="main">
      <div class="form-container">
        <h3>Question Generation Settings</h3>

        <form id="questionForm" method="POST" action="generate_question.php">
          <div class="form-group">
            <label>Select Module:</label>
            <select name="module" required>
              <option value="" disabled selected>Select a module</option>
              <?php foreach($modules as $m): ?>
              <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['filename']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label>Select Vault:</label>
            <select name="vault" required>
              <option value="" disabled selected>Select a vault</option>
              <?php foreach($vaults as $v): ?>
              <option value="<?= $v['id'] ?>"><?= htmlspecialchars($v['subject_name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label>Exam Version:</label>
            <div class="exam-set">
              <label><input type="radio" name="exam_type" value="single" checked> Single Exam</label>
              <label><input type="radio" name="exam_type" value="set"> Set A & Set B</label>
            </div>
          </div>

<div class="form-group">
  <label>Question Types:</label>
  <?php
  $types = [
    'multiple-choice'=>'Multiple Choice',
    'true-false'=>'True / False',
    'identification'=>'Identification',
    'enumeration'=>'Enumeration',
    'essay'=>'Essay',
    'problem-solving'=>'Problem Solving'
  ];
  foreach($types as $key => $label):
  ?>
  <div class="question-type-row">
    <span><?= $label ?></span>
<div class="question-type-counter">
  <button type="button" onclick="changeCount('<?= $key ?>', -1)">-</button>
  <input type="number" name="counts[<?= $key ?>]" value="0" min="0" data-type="<?= $key ?>">
  <input type="hidden" name="question_types[<?= $key ?>]" value="1">
  <button type="button" onclick="changeCount('<?= $key ?>', 1)">+</button>
</div>

  </div>
  <?php endforeach; ?>
</div>


          <div class="form-group">
            <label>Difficulty:</label>
            <select name="difficulty">
              <option value="easy">Easy</option>
              <option value="medium" selected>Medium</option>
              <option value="hard">Hard</option>
            </select>
          </div>

          <button type="submit" class="submit-btn"><i class="fas fa-plus-circle"></i> Generate Questions</button>
        </form>
      </div>
    </div>
  </div>

<script>
function changeCount(type, change){
  const input = document.querySelector(`input[name="counts[${type}]"]`);
  const hidden = document.querySelector(`input[name="question_types[${type}]"]`);
  input.value = Math.max(0,(parseInt(input.value)||0)+change);
  hidden.disabled = input.value == 0; // disable if count = 0
}


document.getElementById('questionForm').addEventListener('submit',function(e){
  let total=0;
  document.querySelectorAll('input[name^="counts"]').forEach(i=>total+=parseInt(i.value||0));
  if(total===0){ e.preventDefault(); alert('Please select at least one question.'); }
});
</script>
</body>
</html>
