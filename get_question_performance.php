<?php
include 'connection.php';
header('Content-Type: application/json');

if (!isset($_GET['vault_id'])) {
  echo json_encode(["error" => "Missing vault_id"]);
  exit;
}

$vault_id = intval($_GET['vault_id']);

// This version checks if performance data exists (manual teacher entry),
// otherwise falls back to student_answers automatically.
$sql = "
SELECT 
  q.id,
  q.question_text,
  COALESCE(p.total_attempts, COUNT(sa.id)) AS total_attempts,
  COALESCE(p.correct_count, SUM(sa.is_correct)) AS correct_count,
  ROUND(
    (COALESCE(p.correct_count, SUM(sa.is_correct)) / NULLIF(COALESCE(p.total_attempts, COUNT(sa.id)), 0)) * 100,
    2
  ) AS accuracy_rate
FROM questions q
LEFT JOIN student_answers sa ON q.id = sa.question_id
LEFT JOIN question_performance p ON q.id = p.question_id
WHERE q.vault_id = ?
GROUP BY q.id
ORDER BY accuracy_rate ASC;
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $vault_id);
$stmt->execute();
$result = $stmt->get_result();

$data = $result->fetch_all(MYSQLI_ASSOC);

echo json_encode($data);
?>
