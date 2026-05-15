<?php
require_once 'connexion.php';
session_start();

if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: offres.php'); exit; }

$stmt = $pdo->prepare("DELETE FROM offres WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);

header('Location: offres.php');
exit;
?>