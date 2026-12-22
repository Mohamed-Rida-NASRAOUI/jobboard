<?php require_once __DIR__ . '/fonctions.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($titre_page) ? h($titre_page) . ' · ' : '' ?>JobBoard</title>
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body>
<header class="haut"><div class="large">
    <a class="logo" href="offres.php">
        <svg viewBox="0 0 30 30" aria-hidden="true"><rect width="30" height="30" rx="8" fill="#ffd447"/><path d="M11 10V8.5A1.5 1.5 0 0 1 12.5 7h5A1.5 1.5 0 0 1 19 8.5V10M7 10h16v12H7zM7 15.5h16" fill="none" stroke="#074a34" stroke-width="2" stroke-linejoin="round"/></svg>
        JobBoard
    </a>
    <nav aria-label="Navigation principale">
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="mon_espace.php">Mon espace</a>
            <a href="logout.php">Déconnexion</a>
            <a class="plein" href="creer_offre.php">Publier une offre</a>
        <?php else: ?>
            <a href="login.php">Se connecter</a>
            <a class="plein" href="inscription.php">S'inscrire</a>
        <?php endif; ?>
    </nav>
</div></header>
<main>
