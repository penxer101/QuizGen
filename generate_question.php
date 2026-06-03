<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $vault_id   = intval($_POST['vault']);
    $module_id  = intval($_POST['module']);
    $difficulty = $_POST['difficulty'];
    $exam_type  = $_POST['exam_type'] ?? 'single'; // single | set

    $question_types = $_POST['question_types'] ?? [];
    $counts         = $_POST['counts'] ?? [];

    if (empty($question_types)) {
        echo "<script>alert('❌ No question types selected.'); window.history.back();</script>";
        exit;
    }

    // Determine sets to generate
    $sets_to_generate = ($exam_type === 'set') ? ['A','B'] : ['SINGLE'];

    // Paths to Python
    $pythonPath = "C:\\Users\\cmlme\\AppData\\Local\\Programs\\Python\\Python313\\python.exe";
    $scriptPath = "C:\\xampp\\htdocs\\System\\generate_question.py";

    foreach ($sets_to_generate as $set) {

        // Delete old questions for this vault + set
        $stmt_del = $conn->prepare("DELETE FROM questions WHERE vault_id=? AND exam_set=?");
        $stmt_del->bind_param("is", $vault_id, $set);
        $stmt_del->execute();

        foreach ($question_types as $type => $value) {
            $num_qs = intval($counts[$type] ?? 0);
            if ($num_qs <= 0) continue;

            // Build Python command
            $cmd = sprintf(
                '%s "%s" %d %d %d %s %s %s 2>&1',
                $pythonPath,
                $scriptPath,
                $vault_id,
                $module_id,
                $num_qs,
                escapeshellarg($type),
                escapeshellarg($difficulty),
                escapeshellarg($set)
            );

            // Run Python
            $output = shell_exec($cmd);

            // Extract JSON
            preg_match('/\{.*\}/s', $output, $matches);
            $jsonPart = $matches[0] ?? '';
            $response = json_decode($jsonPart, true);

            if (!$response || isset($response['error'])) {
                $errorMessage = $response['error'] ?? "Python returned invalid JSON.";
                echo "<script>
                    alert('❌ Generation failed for type $type (Set $set): " . addslashes($errorMessage) . "');
                    window.history.back();
                </script>";
                exit;
            }

            // Insert questions into DB
            if (!empty($response['questions'])) {
                foreach ($response['questions'] as $q) {
                    $q_text  = $q['question_text'] ?? '';
                    $q_type  = $q['question_type'] ?? '';
                    $options = isset($q['options']) ? json_encode($q['options'], JSON_UNESCAPED_UNICODE) : null;
                    $correct = $q['correct_answer'] ?? null;

                    $stmt = $conn->prepare("
                        INSERT INTO questions (vault_id, question_text, question_type, options, correct_answer, exam_set)
                        VALUES (?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->bind_param("isssss", $vault_id, $q_text, $q_type, $options, $correct, $set);
                    $stmt->execute();
                }
            }
        }
    }

    echo "<script>
        alert('✅ Questions successfully generated for " . ($exam_type==='set'?'Set A & B':'Single Exam') . "!');
        window.location.href = 'ViewQuiz.php?vault_id={$vault_id}';
    </script>";
    exit;
}
?>
