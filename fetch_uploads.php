<?php
include "connection.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "User not logged in"]);
    exit;
}

$user_id = $_SESSION['user_id'];
$search = isset($_GET['search']) ? "%" . $_GET['search'] . "%" : "%";

$sql = "SELECT id, filename, description, learning_objectives, filepath
        FROM modules
        WHERE user_id = ? 
          AND (filename LIKE ? 
           OR description LIKE ? 
           OR learning_objectives LIKE ?)
        ORDER BY id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("isss", $user_id, $search, $search, $search);
$stmt->execute();
$result = $stmt->get_result();

$uploads = [];
while ($row = $result->fetch_assoc()) {
    $uploads[] = $row;
}

echo json_encode($uploads);
?>
