<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>JobBoard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <nav>
        <a href="offres.php">🏠 Accueil</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="creer_offre.php">➕ Publier une offre</a>
            <a href="mon_espace.php">👤 Mon espace</a>
            <a href="logout.php">🚪 Déconnexion</a>
            <span>Bonjour, <?= htmlspecialchars($_SESSION['user_nom']) ?></span>
        <?php else: ?>
            <a href="login.php">Se connecter</a>
            <a href="inscription.php">S'inscrire</a>
        <?php endif; ?>
    </nav>
</header>
<main>