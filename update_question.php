<?php
include 'connection.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data || !isset($data['id'])) {
    die("Invalid request.");
}

$id = intval($data['id']);
$question_text = trim($data['question_text']);
$type = trim($data['question_type']);
$difficulty = trim($data['difficulty']);
$options_json = json_encode($data['options'], JSON_UNESCAPED_UNICODE);

// Update with or without options column
$colCheck = $conn->query("SHOW COLUMNS FROM questions LIKE 'options'");
if ($colCheck && $colCheck->num_rows > 0) {
    $stmt = $conn->prepare("UPDATE questions SET question_text=?, question_type=?, difficulty=?, options=? WHERE id=?");
    $stmt->bind_param("ssssi", $question_text, $type, $difficulty, $options_json, $id);
} else {
    $stmt = $conn->prepare("UPDATE questions SET question_text=?, question_type=?, difficulty=? WHERE id=?");
    $stmt->bind_param("sssi", $question_text, $type, $difficulty, $id);
}

if ($stmt->execute()) {
    echo "✅ Question updated successfully.";
} else {
    echo "❌ Update failed.";
}
?>
