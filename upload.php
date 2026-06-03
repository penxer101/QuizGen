<?php
include "connection.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "User not logged in.";
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['file'])) {
        echo "No file uploaded.";
        exit;
    }

    $file = $_FILES['file'];
    $desc = isset($_POST['description']) ? trim($_POST['description']) : '';
    $objectives = isset($_POST['learning_objectives']) ? trim($_POST['learning_objectives']) : '';

    // ✅ Validation for learning objectives
    if (strlen($objectives) < 60) {
        echo "Learning objectives must be at least 60 characters long.";
        exit;
    }

    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = basename($file["name"]);
    $targetFile = $targetDir . uniqid('', true) . "_" . $fileName;

    if (move_uploaded_file($file["tmp_name"], $targetFile)) {
        $stmt = $conn->prepare("
            INSERT INTO modules (user_id, filename, filepath, description, learning_objectives)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("issss", $user_id, $fileName, $targetFile, $desc, $objectives);

        if ($stmt->execute()) {
            echo "success";
        } else {
            echo "Database error: " . $conn->error;
        }

        $stmt->close();
    } else {
        echo "File upload failed.";
    }
}
?>
