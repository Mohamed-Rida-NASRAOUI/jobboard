<?php
require_once 'fonctions.php';
require_once 'connexion.php';
exiger_connexion();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM offres WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$offre = $stmt->fetch();
if (!$offre) { header('Location: mon_espace.php'); exit; }

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$offre, $erreur] = lire_offre();
    if (!$erreur) {
        $stmt = $pdo->prepare("UPDATE offres SET titre=?, description=?, salaire=?, lieu=?, type_contrat=? WHERE id=? AND user_id=?");
        $stmt->execute([$offre['titre'], $offre['description'], $offre['salaire'] === '' ? null : $offre['salaire'], $offre['lieu'], $offre['type_contrat'], $id, $_SESSION['user_id']]);
        header('Location: offre.php?id=' . $id);
        exit;
    }
}

$titre_page = "Modifier l'offre";
$bouton = 'Enregistrer';
include 'header.php';
include 'formulaire_offre.php';
include 'footer.php';
