<?php
include 'connection.php';

if (!isset($_GET['vault_id'])) {
    die("Error: Missing vault ID.");
}

$vault_id = intval($_GET['vault_id']);
$exam_set = isset($_GET['set']) ? strtoupper($_GET['set']) : 'SINGLE';

if (!in_array($exam_set, ['SINGLE','A','B'])) {
    $exam_set = 'SINGLE';
}

/* ===============================
   Fetch vault info
================================ */
$vault_query = $conn->prepare("SELECT subject_name FROM vaults WHERE id = ?");
$vault_query->bind_param("i", $vault_id);
$vault_query->execute();
$vault = $vault_query->get_result()->fetch_assoc();

if (!$vault) {
    die("Vault not found.");
}

/* ===============================
   Detect if exam_set column exists
================================ */
$hasExamSet = false;
$check = $conn->query("SHOW COLUMNS FROM questions LIKE 'exam_set'");
if ($check && $check->num_rows > 0) {
    $hasExamSet = true;
}

/* ===============================
   Fetch questions (SAFE)
================================ */
if ($hasExamSet) {
    $query = $conn->prepare("
        SELECT * FROM questions
        WHERE vault_id = ?
          AND exam_set = ?
        ORDER BY id ASC
    ");
    $query->bind_param("is", $vault_id, $exam_set);
} else {
    // Backward compatibility
    $query = $conn->prepare("
        SELECT * FROM questions
        WHERE vault_id = ?
        ORDER BY id ASC
    ");
    $query->bind_param("i", $vault_id);
}

$query->execute();
$questions = $query->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($vault['subject_name']) ?> — Quiz Management</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

<style>

    body {
      background: #f4f5f7;
      color: #2d2d2d;
      font-family: "Inter", system-ui, sans-serif;
      margin: 0;
      padding: 0;
    }
    header {
      background: #ffffff;
      border-bottom: 1px solid #e5e5e5;
      padding: 1rem 2rem;
      font-size: 1.2rem;
      font-weight: 600;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 100;
    }
    .main { display: flex; height: calc(100vh - 70px); }
    .left-panel { flex: 2.5; overflow-y: auto; padding: 2rem; }
    .question-box {
      background: #ffffff;
      border: 1px solid #ddd;
      border-radius: 1rem;
      padding: 1.2rem 1.5rem;
      margin-bottom: 1.5rem;
      transition: box-shadow 0.2s;
    }
    .question-box:hover { box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
    .question-text {
      width: 100%;
      border: 1px solid #ddd;
      background: #fafafa;
      border-radius: 0.6rem;
      padding: 0.8rem;
      font-size: 1rem;
      resize: vertical;
      margin-bottom: 1rem;
    }
    .save-btn {
      background: #4c6ef5;
      color: white;
      border: none;
      padding: 0.5rem 1rem;
      border-radius: 0.5rem;
      cursor: pointer;
      font-weight: 500;
      transition: background 0.3s;
    }
    .save-btn:hover { background: #3b5bdb; }
    .option-list {
      background: #f9fafb;
      border: 1px solid #e5e5e5;
      border-radius: 0.6rem;
      padding: 0.5rem 0.8rem;
      margin-top: 0.5rem;
    }
    .option-item { margin: 0.3rem 0; }
    .correct-answer {
      margin-top: 0.8rem;
      padding: 0.6rem;
      border-radius: 0.5rem;
    }
    .has-answer {
      background: #f6fff8;
      border: 1px solid #c7efc2;
      color: #1d7a37;
    }
    .no-answer {
      background: #fff7f7;
      border: 1px solid #f1b0b0;
      color: #a33a3a;
    }
    .right-panel {
      flex: 1;
      background: #fdfdfd;
      border-left: 1px solid #e5e5e5;
      display: flex;
      flex-direction: column;
      padding: 1.5rem;
    }
    .answer-output {
      flex: 1;
      background: #f7f7f9;
      border: 1px solid #ddd;
      border-radius: 0.8rem;
      padding: 1rem;
      overflow-y: auto;
      white-space: pre-wrap;
      font-size: 0.95rem;
      line-height: 1.5;
      margin-bottom: 1rem;
    }
    .generate-btn {
      background: #4c6ef5;
      color: white;
      border: none;
      padding: 0.8rem;
      border-radius: 0.6rem;
      cursor: pointer;
      font-weight: 500;
      transition: background 0.3s;
    }
    .generate-btn:hover { background: #3b5bdb; }
</style>
</head>

<body>

<header>
  <?= htmlspecialchars($vault['subject_name']) ?> — Quiz Management
</header>

<!-- ===============================
     SET SWITCHER
================================ -->
<div style="padding:1rem 2rem;">
  <a href="?vault_id=<?= $vault_id ?>&set=SINGLE">Single</a> |
  <a href="?vault_id=<?= $vault_id ?>&set=A">Set A</a> |
  <a href="?vault_id=<?= $vault_id ?>&set=B">Set B</a>
</div>

<div class="main" id="mainLayout">
<div class="left-panel" id="questionsSection">

<?php if (empty($questions)): ?>
    <p><strong>No questions found for this set.</strong></p>
<?php endif; ?>

<?php foreach ($questions as $q): ?>
<div class="question-box" data-id="<?= $q['id']; ?>">
<textarea class="question-text"><?= htmlspecialchars(
    preg_replace('/^\[SET (A|B)\]\s*/', '', $q['question_text'])
); ?></textarea>

<?php
if (!empty($q['options'])) {
    $opts = json_decode($q['options'], true);
    echo '<div class="option-list">';
    if (is_array($opts)) {
        foreach ($opts as $key => $val) {
            echo '<div class="option-item">• ' . htmlspecialchars("$key. $val") . '</div>';
        }
    }
    echo '</div>';
}
?>

<?php if (!empty($q['correct_answer'])): ?>
<div class="correct-answer has-answer">
<b>✅ Correct Answer:</b> <?= htmlspecialchars($q['correct_answer']); ?>
</div>
<?php else: ?>
<div class="correct-answer no-answer">
❌ No answer generated yet.
</div>
<?php endif; ?>

<button class="save-btn">💾 Save</button>
</div>
<?php endforeach; ?>

</div>

<div class="right-panel">
<div class="answer-output" id="answerOutput">
💡 Click “Generate All Answers” to create answers automatically.
</div>

<button class="generate-btn" id="generateBtn">
⚙️ Generate All Answers
</button>

<button 
  class="generate-btn"
  style="margin-top:10px;background:#2e1d42;"
  onclick="window.location.href='Print.php?vault_id=<?= $vault_id ?>&set=<?= $exam_set ?>'">
  🖨️ Print Preview
</button>

</div>
</div>

<script>
document.getElementById('generateBtn').addEventListener('click', () => {
fetch('generate_answers_from_vault.php', {
method: 'POST',
headers: {'Content-Type': 'application/x-www-form-urlencoded'},
body: 'vault_id=<?= $vault_id ?>&set=<?= $exam_set ?>'
})
.then(res => res.json())
.then(data => {
alert(data.success ? 'Answers generated!' : 'Error');
location.reload();
});
});
</script>

</body>
</html>