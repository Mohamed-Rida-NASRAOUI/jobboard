<?php
require_once 'connexion.php';
session_start();

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: offres.php'); exit; }

$stmt = $pdo->prepare("SELECT offres.*, users.nom AS entreprise FROM offres JOIN users ON offres.user_id = users.id WHERE offres.id = ?");
$stmt->execute([$id]);
$offre = $stmt->fetch();

if (!$offre) { echo "<p>Offre introuvable.</p>"; exit; }

$stmt2 = $pdo->prepare("SELECT users.nom, users.cv FROM candidatures JOIN users ON candidatures.user_id = users.id WHERE candidatures.offre_id = ?");
$stmt2->execute([$id]);
$candidats = $stmt2->fetchAll();

$dejaPostule = false;
if (isset($_SESSION['user_id'])) {
    $stmt3 = $pdo->prepare("SELECT id FROM candidatures WHERE user_id = ? AND offre_id = ?");
    $stmt3->execute([$_SESSION['user_id'], $id]);
    $dejaPostule = $stmt3->fetch() ? true : false;
}

include 'header.php';
?>

<h1><?= htmlspecialchars($offre['titre']) ?></h1>
<p><strong>Entreprise :</strong> <?= htmlspecialchars($offre['entreprise']) ?></p>
<p><strong>Lieu :</strong> <?= htmlspecialchars($offre['lieu']) ?></p>
<p><strong>Contrat :</strong> <?= htmlspecialchars($offre['type_contrat']) ?></p>
<p><strong>Salaire :</strong> <?= $offre['salaire'] ? htmlspecialchars($offre['salaire']) . ' €' : 'Non précisé' ?></p>
<p><strong>Description :</strong> <?= nl2br(htmlspecialchars($offre['description'])) ?></p>

<?php if (isset($_SESSION['user_id'])): ?>
    <?php if ($dejaPostule): ?>
        <a href="retirer.php?id=<?= $offre['id'] ?>" class="btn-danger">Retirer ma candidature</a>
    <?php else: ?>
        <a href="postuler.php?id=<?= $offre['id'] ?>" class="btn">Postuler</a>
    <?php endif; ?>

    <?php if ($_SESSION['user_id'] == $offre['user_id']): ?>
        <a href="modifier_offre.php?id=<?= $offre['id'] ?>">Modifier</a>
        <a href="supprimer_offre.php?id=<?= $offre['id'] ?>" class="btn-danger">Supprimer</a>
    <?php endif; ?>
<?php else: ?>
    <p><a href="login.php">Connectez-vous</a> pour postuler.</p>
<?php endif; ?>

<?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $offre['user_id']): ?>
    <h2>Candidats (<?= count($candidats) ?>)</h2>
    <?php if (empty($candidats)): ?>
        <p>Aucun candidat pour le moment.</p>
    <?php else: ?>
        <?php foreach ($candidats as $c): ?>
            <div class="carte">
                <p><strong><?= htmlspecialchars($c['nom']) ?></strong></p>
                <p><?= nl2br(htmlspecialchars($c['cv'])) ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
<?php endif; ?>

</main>
</body>
</html>