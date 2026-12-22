<?php
require_once 'fonctions.php';
require_once 'connexion.php';
exiger_connexion();

$erreur = '';
$offre = ['titre' => '', 'description' => '', 'salaire' => '', 'lieu' => '', 'type_contrat' => 'CDI'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$offre, $erreur] = lire_offre();
    if (!$erreur) {
        $stmt = $pdo->prepare("INSERT INTO offres (titre, description, salaire, lieu, type_contrat, user_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$offre['titre'], $offre['description'], $offre['salaire'] === '' ? null : $offre['salaire'], $offre['lieu'], $offre['type_contrat'], $_SESSION['user_id']]);
        header('Location: offres.php');
        exit;
    }
}

$titre_page = 'Publier une offre';
$bouton = 'Publier';
include 'header.php';
include 'formulaire_offre.php';
include 'footer.php';
