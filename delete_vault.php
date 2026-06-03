<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: Login.php'); exit; }
require 'connection.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { die('Invalid vault.'); }

$stmt = $conn->prepare("SELECT id FROM vaults WHERE id=? AND user_id=?");
$stmt->bind_param('ii', $id, $_SESSION['user_id']);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) { die('Not allowed.'); }

$conn->query("DELETE FROM cards WHERE vault_id=".$id);
$conn->query("DELETE FROM vault_shares WHERE vault_id=".$id);
$conn->query("DELETE FROM vaults WHERE id=".$id);

$back = isset($_GET['from']) && $_GET['from']==='public' ? 'PublicVault.php' : 'Vault.php';
header("Location: $back");
exit;
