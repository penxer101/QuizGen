<?php
header('Content-Type: application/json');
include 'connection.php';

// Accept POST (Your fetch uses POST)
$vault_id = intval($_POST['vault_id'] ?? 0);

if (!$vault_id) {
    echo json_encode(["error" => "Missing vault ID (POST)"]);
    exit;
}

$cmd = escapeshellcmd("python generate_answers_from_vault.py $vault_id");
$output = shell_exec($cmd);

echo $output;
?>
