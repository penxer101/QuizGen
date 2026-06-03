<?php
include 'connection.php';

/* =====================================================
   1. GET VAULT + EXAM SET
===================================================== */
$vault_id = intval($_GET['vault_id'] ?? 0);
$exam_set = strtoupper($_GET['set'] ?? 'SINGLE'); // SINGLE | A | B

if (!in_array($exam_set, ['SINGLE','A','B'])) {
    $exam_set = 'SINGLE';
}

if ($vault_id <= 0) {
    die("Invalid vault.");
}

/* =====================================================
   2. FETCH VAULT INFO
===================================================== */
$vaultRes = $conn->prepare("SELECT subject_name, course_no FROM vaults WHERE id = ?");
$vaultRes->bind_param("i", $vault_id);
$vaultRes->execute();
$vaultRow = $vaultRes->get_result()->fetch_assoc();

$vaultName = $vaultRow['subject_name'] ?? "Course Quiz";
$courseNo  = $vaultRow['course_no'] ?? "N/A";

/* =====================================================
   3. CHECK IF OPTIONS COLUMN EXISTS
===================================================== */
$hasOptions = false;
$colRes = $conn->query("SHOW COLUMNS FROM questions LIKE 'options'");
if ($colRes && $colRes->num_rows > 0) $hasOptions = true;

/* =====================================================
   4. FETCH QUESTIONS USING exam_set COLUMN LIKE VIEWQUIZ
===================================================== */
$hasExamSet = false;
$check = $conn->query("SHOW COLUMNS FROM questions LIKE 'exam_set'");
if ($check && $check->num_rows > 0) {
    $hasExamSet = true;
}

if ($hasExamSet) {
    $sql = $hasOptions
        ? "SELECT question_text, question_type, options 
           FROM questions 
           WHERE vault_id = ? AND exam_set = ? 
           ORDER BY id ASC"
        : "SELECT question_text, question_type 
           FROM questions 
           WHERE vault_id = ? AND exam_set = ? 
           ORDER BY id ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $vault_id, $exam_set);
} else {
    // fallback to old text-based [SET] logic
    $whereSet = "";
    $params   = [$vault_id];
    $types    = "i";

    if ($exam_set === 'A' || $exam_set === 'B') {
        $whereSet = " AND question_text LIKE ?";
        $params[] = "[SET {$exam_set}]%";
        $types   .= "s";
    } else {
        $whereSet = " AND question_text NOT LIKE '[SET A]%' AND question_text NOT LIKE '[SET B]%'";
    }

    $sql = $hasOptions
        ? "SELECT question_text, question_type, options 
           FROM questions 
           WHERE vault_id = ? {$whereSet} 
           ORDER BY id ASC"
        : "SELECT question_text, question_type 
           FROM questions 
           WHERE vault_id = ? {$whereSet} 
           ORDER BY id ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();


/* =====================================================
   5. NORMALIZE AND ORGANIZE QUESTIONS
===================================================== */
function normalize_type($raw) {
    $t = strtolower(trim((string)$raw));
    $map = [
        'multiple-choice' => ['multiple-choice','multiple choice','multiple_choice','mcq','multiplechoice'],
        'true-false'      => ['true-false','true/false','true_false','tf','t/f','truefalse'],
        'identification'  => ['identification','identify','id','identification.','identification:'],
        'enumeration'     => ['enumeration','enumerate','list','listing'],
        'short-answer'    => ['short-answer','short answer','shortanswer','essay','essay/short answer','essay-short']
    ];
    foreach ($map as $canon => $aliases) {
        if (in_array($t, $aliases, true)) return $canon;
    }
    return $t;
}

$questions_by_type = [];
while ($row = $result->fetch_assoc()) {
    $canon = normalize_type($row['question_type'] ?? '');
    $cleanText = preg_replace('/^\[SET\s+[AB]\]\s*/i', '', $row['question_text']);
    $questions_by_type[$canon][] = [
        'text' => $cleanText,
        'options' => $hasOptions ? ($row['options'] ?? null) : null
    ];
}


/* =====================================================
   6. INSTRUCTIONS + ORDER
===================================================== */
$instructions = [
    "multiple-choice" => "Choose the letter of the correct answer.",
    "true-false"      => "Write TRUE if the statement is correct and FALSE if it is incorrect.",
    "identification"  => "Identify what is being described.",
    "enumeration"     => "Enumerate the required items completely.",
    "short-answer"    => "Answer the following questions briefly and clearly."
];

$ordered_types = [
    "multiple-choice",
    "true-false",
    "identification",
    "enumeration",
    "short-answer"
];

/* =====================================================
   7. MC OPTIONS RENDERER
===================================================== */
function render_mc_options($options_json) {
    if (!$options_json) return false;
    $opts = json_decode($options_json, true);
    if (!is_array($opts)) return false;

    $is_assoc = array_keys($opts) !== range(0, count($opts)-1);
    $out = "<div class='mc-options'>";
    if ($is_assoc) {
        foreach ($opts as $k => $v) {
            $out .= "<div class='mc-item'><strong>" . htmlspecialchars(strtoupper($k)) . ".</strong> " . htmlspecialchars($v) . "</div>";
        }
    } else {
        $letters = range('A','Z');
        foreach ($opts as $i => $v) {
            $out .= "<div class='mc-item'><strong>{$letters[$i]}.</strong> " . htmlspecialchars($v) . "</div>";
        }
    }
    $out .= "</div>";
    return $out;

}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Print Preview - <?= htmlspecialchars($vaultName) ?></title>
<style>
body { font-family: "Times New Roman", serif; color: #000; background: #f5f5f5; margin: 0; padding: 0; }
.toolbar { background: #fff; padding: 15px 30px; border-bottom: 1px solid #ddd; display:flex; justify-content:space-between; align-items:center; position:sticky; top:0; z-index:10; }
.toolbar button { background-color:#2e1d42; color:#fff; padding:8px 16px; border-radius:6px; border:none; cursor:pointer; font-size:14px; }
.toolbar button:hover { background-color:#452c63; }
.set-buttons { text-align:center; margin:15px 0; }
.set-buttons a { display:inline-block; margin:0 5px; padding:6px 12px; background:#2e1d42; color:#fff; text-decoration:none; border-radius:6px; }
.set-buttons a.active { background:#452c63; }
.print-area { width:8.5in; min-height:11in; background:white; margin:30px auto; padding:1in; }
.edit-header { background:#fafafa; border:1px solid #ccc; border-radius:8px; padding:15px 20px; margin:20px auto; width:80%; }
.edit-header input { padding:6px; margin:4px; width:200px; font-family:"Times New Roman", serif; }
.school-header { display:flex; align-items:center; justify-content:space-between; text-align:center; margin-bottom:25px; }
.school-header img { width:90px; height:90px; object-fit:contain; }
.header-text { flex:1; padding:0 20px; }
.header-text h2 { margin:0; font-size:20px; }
.header-text p { margin:4px 0; font-size:15px; }
.quiz-title { text-align:center; margin:30px 0 15px; }
.quiz-title h2 { font-size:18px; text-decoration:underline; margin-bottom:3px; }
.quiz-title p { font-size:14px; margin:0; }
h3.section-title { font-size:17px; margin-top:35px; margin-bottom:5px; text-transform:uppercase; }
.instruction-text { font-style:italic; margin-bottom:10px; }
ol { font-size:16px; line-height:1.8; padding-left:25px; }
.answer-line { display:block; border-bottom:1px solid #000; width:80%; margin-top:5px; margin-bottom:8px; }
.mc-options { margin-left: 18px; margin-top:6px; margin-bottom:10px; }
.mc-item { margin:4px 0; }
@media print { .toolbar, .edit-header, .set-buttons { display:none; } body { background:#fff; } .print-area { margin:0; padding:1in; box-shadow:none; } }
</style>
</head>
<body>


<div class="toolbar">
    <span><b>Print Preview</b></span>
    <button onclick="window.print()">🖨 Print</button>
</div>

<div class="set-buttons">
    <a href="?vault_id=<?= $vault_id ?>&set=SINGLE" class="<?= $exam_set=='SINGLE'?'active':'' ?>">Single</a>
    <a href="?vault_id=<?= $vault_id ?>&set=A" class="<?= $exam_set=='A'?'active':'' ?>">Set A</a>
    <a href="?vault_id=<?= $vault_id ?>&set=B" class="<?= $exam_set=='B'?'active':'' ?>">Set B</a>
</div>

<div class="edit-header">
    <h4>Edit Header Information</h4>
    <form id="headerForm">
        <label>Left Logo: <input type="file" id="leftLogo" accept="image/*"></label>
        <label>Right Logo: <input type="file" id="rightLogo" accept="image/*"></label><br>
        <label>School Name: <input type="text" id="schoolName" value="UNIVERSITY OF LA SALETTE, INC."></label>
        <label>Address: <input type="text" id="address" value="Santiago City, Isabela, Philippines"></label><br>
        <label>Department: <input type="text" id="department" value="College of Information Technology"></label>
        <label>Semester: <input type="text" id="semester" value="Second Semester, Academic Year 2024–2025"></label><br>
        <button type="button" onclick="updateHeader()">Update Header</button>
    </form>
</div>

<div class="print-area">
    <div class="school-header">
        <img id="leftLogoPreview" src="uploads/ulas-left.png" alt="Left Logo">
        <div class="header-text">
            <h2 id="schoolNameText">UNIVERSITY OF LA SALETTE, INC.</h2>
            <p id="addressText">Santiago City, Isabela, Philippines</p>
            <p><strong id="departmentText">College of Information Technology</strong></p>
            <p id="semesterText"><em>Second Semester, Academic Year 2024–2025</em></p>
        </div>
        <img id="rightLogoPreview" src="uploads/ulas-right.png" alt="Right Logo">
    </div>

    <div class="quiz-title">
        <h2><?= htmlspecialchars($vaultName) ?></h2>
        <p>Course No: <?= htmlspecialchars($courseNo) ?></p>
        <p><strong>Exam Set: <?= $exam_set === 'SINGLE' ? 'Single Exam' : "Set {$exam_set}" ?></strong></p>
    </div>

    <p><strong>Name: ___________________________&nbsp;&nbsp;&nbsp;&nbsp;Score: _______/______</strong></p>
    <p><strong>Date: ___________________________&nbsp;&nbsp;&nbsp;&nbsp;Instructor: ___________________________</strong></p>

    <?php
    $hasQuestions = false;
    foreach ($ordered_types as $type):
        if (empty($questions_by_type[$type])) continue;
        $hasQuestions = true;
    ?>
        <h3 class="section-title"><?= strtoupper(str_replace('-', ' ', $type)) ?></h3>
        <p class="instruction-text"><?= htmlspecialchars($instructions[$type] ?? 'Answer the following questions.') ?></p>

        <ol>
            <?php foreach ($questions_by_type[$type] as $item):
                $qtext = $item['text'];
                $options_json = $item['options'] ?? null;
            ?>
                <li>
                    <?= nl2br(htmlspecialchars($qtext)) ?>

                    <?php if ($type === 'true-false'): ?>
                        <br>A. True&nbsp;&nbsp;&nbsp;B. False

                    <?php elseif ($type === 'multiple-choice'): ?>
                        <?= render_mc_options($options_json) ?: "<br>A. _______&nbsp;&nbsp;&nbsp;B. _______&nbsp;&nbsp;&nbsp;C. _______&nbsp;&nbsp;&nbsp;D. _______" ?>

                    <?php elseif ($type === 'identification'): ?>
                        <div class="answer-line"></div>

                    <?php elseif ($type === 'enumeration'): ?>
                        <div class="answer-line"></div>
                        <div class="answer-line"></div>
                        <div class="answer-line"></div>
                        <div class="answer-line"></div>
                        <div class="answer-line"></div>

                    <?php elseif ($type === 'short-answer'): ?>
                        <div class="answer-line" style="width:100%;"></div>
                        <div class="answer-line" style="width:100%;"></div>

                    <?php else: ?>
                        <div class="answer-line"></div>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    <?php endforeach; ?>

    <?php if (!$hasQuestions): ?>
        <p>No questions found for this quiz.</p>
    <?php endif; ?>
</div>

<script>
function updateHeader() {
    const schoolName = document.getElementById("schoolName").value;
    const address = document.getElementById("address").value;
    const department = document.getElementById("department").value;
    const semester = document.getElementById("semester").value;
    const leftLogo = document.getElementById("leftLogo").files[0];
    const rightLogo = document.getElementById("rightLogo").files[0];

    document.getElementById("schoolNameText").textContent = schoolName;
    document.getElementById("addressText").textContent = address;
    document.getElementById("departmentText").textContent = department;
    document.getElementById("semesterText").textContent = semester;

    localStorage.setItem("header_schoolName", schoolName);
    localStorage.setItem("header_address", address);
    localStorage.setItem("header_department", department);
    localStorage.setItem("header_semester", semester);

    if (leftLogo) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const base64 = e.target.result;
            document.getElementById("leftLogoPreview").src = base64;
            localStorage.setItem("header_leftLogo", base64);
        };
        reader.readAsDataURL(leftLogo);
    }
    if (rightLogo) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const base64 = e.target.result;
            document.getElementById("rightLogoPreview").src = base64;
            localStorage.setItem("header_rightLogo", base64);
        };
        reader.readAsDataURL(rightLogo);
    }

    alert("✅ Header updated successfully!");
}

window.addEventListener("load", function() {
    const schoolName = localStorage.getItem("header_schoolName");
    const address = localStorage.getItem("header_address");
    const department = localStorage.getItem("header_department");
    const semester = localStorage.getItem("header_semester");
    const leftLogo = localStorage.getItem("header_leftLogo");
    const rightLogo = localStorage.getItem("header_rightLogo");

    if (schoolName) { document.getElementById("schoolName").value = schoolName; document.getElementById("schoolNameText").textContent = schoolName; }
    if (address) { document.getElementById("address").value = address; document.getElementById("addressText").textContent = address; }
    if (department) { document.getElementById("department").value = department; document.getElementById("departmentText").textContent = department; }
    if (semester) { document.getElementById("semester").value = semester; document.getElementById("semesterText").textContent = semester; }
    if (leftLogo) document.getElementById("leftLogoPreview").src = leftLogo;
    if (rightLogo) document.getElementById("rightLogoPreview").src = rightLogo;
});
</script>

</body>
</html>
