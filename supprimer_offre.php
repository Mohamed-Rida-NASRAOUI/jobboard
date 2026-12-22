<?php
require_once 'fonctions.php';
require_once 'connexion.php';
$id = exiger_action();

$stmt = $pdo->prepare("DELETE FROM offres WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);

// Si l'offre a bien été supprimée, ses candidatures n'ont plus de raison d'être.
if ($stmt->rowCount() > 0) {
    $pdo->prepare("DELETE FROM candidatures WHERE offre_id = ?")->execute([$id]);
}

header('Location: mon_espace.php');
exit;
