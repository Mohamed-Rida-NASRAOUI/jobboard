<?php
require_once 'connexion.php';
session_start();

if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: offres.php'); exit; }

$stmt = $pdo->prepare("INSERT IGNORE INTO candidatures (user_id, offre_id) VALUES (?, ?)");
$stmt->execute([$_SESSION['user_id'], $id]);

header('Location: offre.php?id=' . $id);
exit;
?>