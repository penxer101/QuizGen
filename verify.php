<?php
include 'connection.php';

if (isset($_GET['token'])) {
    $token = $_GET['token'];
    $sql = "SELECT id FROM users WHERE verification_token = ? AND is_verified = 0";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $update = $conn->prepare("UPDATE users SET is_verified = 1, verification_token = NULL WHERE verification_token = ?");
        $update->bind_param("s", $token);
        $update->execute();
        echo "<h2>Verified! You may now <a href='login.php'>log in</a>.</h2>";
    } else {
        echo "<h2>Invalid or expired token.</h2>";
    }
} else {
    echo "<h2>No token provided.</h2>";
}
