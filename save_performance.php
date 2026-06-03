<?php
include 'connection.php';

$data = json_decode(file_get_contents("php://input"), true);
$question_id = intval($data['question_id']);
$correct_count = intval($data['correct_count']);
$total_attempts = intval($data['total_attempts']);

// Check if performance record exists
$check = $conn->prepare("SELECT id FROM question_performance WHERE question_id = ?");
$check->bind_param("i", $question_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
  $update = $conn->prepare("UPDATE question_performance SET correct_count=?, total_attempts=? WHERE question_id=?");
  $update->bind_param("iii", $correct_count, $total_attempts, $question_id);
  $update->execute();
} else {
  $insert = $conn->prepare("INSERT INTO question_performance (question_id, correct_count, total_attempts) VALUES (?, ?, ?)");
  $insert->bind_param("iii", $question_id, $correct_count, $total_attempts);
  $insert->execute();
}

echo json_encode(["status" => "success"]);
?>
