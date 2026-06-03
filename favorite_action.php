<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized");
}

if (isset($_GET['vault_id'])) {
    $vault_id = intval($_GET['vault_id']);
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("INSERT IGNORE INTO favorites (user_id, vault_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $vault_id);

    if ($stmt->execute()) {
        header("Location: Favorite.php?success=1");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
} else {
    echo "Invalid request.";
}
