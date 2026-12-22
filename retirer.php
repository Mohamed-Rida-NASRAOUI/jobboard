<?php
require_once 'fonctions.php';
require_once 'connexion.php';
$id = exiger_action();

$stmt = $pdo->prepare("DELETE FROM candidatures WHERE user_id = ? AND offre_id = ?");
$stmt->execute([$_SESSION['user_id'], $id]);

header('Location: offre.php?id=' . $id);
exit;
