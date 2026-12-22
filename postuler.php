<?php
require_once 'fonctions.php';
require_once 'connexion.php';
$id = exiger_action();

// On vérifie que l'offre existe avant d'enregistrer la candidature.
$stmt = $pdo->prepare("INSERT IGNORE INTO candidatures (user_id, offre_id) SELECT ?, id FROM offres WHERE id = ?");
$stmt->execute([$_SESSION['user_id'], $id]);

header('Location: offre.php?id=' . $id);
exit;
