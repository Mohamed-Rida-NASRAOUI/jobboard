<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'connexion.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Récupérer les infos de l'utilisateur
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Ses offres publiées
$stmt2 = $pdo->prepare("
    SELECT offres.*, COUNT(candidatures.id) AS nb_candidats
    FROM offres
    LEFT JOIN candidatures ON offres.id = candidatures.offre_id
    WHERE offres.user_id = ?
    GROUP BY offres.id
    ORDER BY offres.created_at DESC
");
$stmt2->execute([$user_id]);
$mes_offres = $stmt2->fetchAll();

// Ses candidatures
$stmt3 = $pdo->prepare("
    SELECT offres.id, offres.titre, offres.lieu, offres.type_contrat, users.nom AS entreprise, candidatures.created_at
    FROM candidatures
    JOIN offres ON candidatures.offre_id = offres.id
    JOIN users ON offres.user_id = users.id
    WHERE candidatures.user_id = ?
    ORDER BY candidatures.created_at DESC
");
$stmt3->execute([$user_id]);
$mes_candidatures = $stmt3->fetchAll();

include 'header.php';
?>

<h1>Mon espace</h1>

<h2>Mes informations</h2>
<div class="carte">
    <p><strong>Nom :</strong> <?= htmlspecialchars($user['nom']) ?></p>
    <p><strong>Email :</strong> <?= htmlspecialchars($user['email']) ?></p>
    <p><strong>CV :</strong></p>
    <p><?= $user['cv'] ? nl2br(htmlspecialchars($user['cv'])) : '<em>Non renseigné</em>' ?></p>
</div>

<h2>Mes offres publiées (<?= count($mes_offres) ?>)</h2>
<?php if (empty($mes_offres)): ?>
    <p>Vous n'avez pas encore publié d'offre. <a href="creer_offre.php">Publier une offre</a></p>
<?php else: ?>
    <?php foreach ($mes_offres as $offre): ?>
        <div class="carte">
            <h2><?= htmlspecialchars($offre['titre']) ?></h2>
            <p><strong>Lieu :</strong> <?= htmlspecialchars($offre['lieu']) ?></p>
            <p><strong>Contrat :</strong> <?= htmlspecialchars($offre['type_contrat']) ?></p>
            <p><strong>Candidats :</strong> <?= $offre['nb_candidats'] ?></p>
            <a href="offre.php?id=<?= $offre['id'] ?>">Voir</a>
            <a href="modifier_offre.php?id=<?= $offre['id'] ?>">Modifier</a>
            <a href="supprimer_offre.php?id=<?= $offre['id'] ?>" class="btn-danger">Supprimer</a>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<h2>Mes candidatures (<?= count($mes_candidatures) ?>)</h2>
<?php if (empty($mes_candidatures)): ?>
    <p>Vous n'avez postulé à aucune offre.</p>
<?php else: ?>
    <?php foreach ($mes_candidatures as $c): ?>
        <div class="carte">
            <h2><?= htmlspecialchars($c['titre']) ?></h2>
            <p><strong>Entreprise :</strong> <?= htmlspecialchars($c['entreprise']) ?></p>
            <p><strong>Lieu :</strong> <?= htmlspecialchars($c['lieu']) ?></p>
            <p><strong>Contrat :</strong> <?= htmlspecialchars($c['type_contrat']) ?></p>
            <a href="offre.php?id=<?= $c['id'] ?>">Voir l'offre</a>
            <a href="retirer.php?id=<?= $c['id'] ?>" class="btn-danger">Retirer ma candidature</a>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

</main>
</body>
</html>