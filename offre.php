<?php
require_once 'fonctions.php';
require_once 'connexion.php';

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: offres.php'); exit; }

$stmt = $pdo->prepare("SELECT offres.*, users.nom AS entreprise FROM offres JOIN users ON offres.user_id = users.id WHERE offres.id = ?");
$stmt->execute([(int) $id]);
$offre = $stmt->fetch();

if (!$offre) {
    http_response_code(404);
    $titre_page = 'Offre introuvable';
    include 'header.php';
    echo '<div class="large page"><div class="vide"><h1>Offre introuvable</h1><p>Elle a peut-être été retirée. <a href="offres.php">Voir toutes les offres</a></p></div></div>';
    include 'footer.php';
    exit;
}

$connecte = isset($_SESSION['user_id']);
$proprietaire = $connecte && $_SESSION['user_id'] == $offre['user_id'];
$candidats = [];
$dejaPostule = false;

if ($proprietaire) {
    $stmt = $pdo->prepare("SELECT users.nom, users.cv FROM candidatures JOIN users ON candidatures.user_id = users.id WHERE candidatures.offre_id = ?");
    $stmt->execute([$offre['id']]);
    $candidats = $stmt->fetchAll();
}

if ($connecte) {
    $stmt = $pdo->prepare("SELECT id FROM candidatures WHERE user_id = ? AND offre_id = ?");
    $stmt->execute([$_SESSION['user_id'], $offre['id']]);
    $dejaPostule = (bool) $stmt->fetch();
}

$titre_page = $offre['titre'];
include 'header.php';
?>
<div class="large">
    <a class="retour" href="offres.php">← Toutes les offres</a>
    <div class="fiche">
        <div>
            <article class="bloc">
                <div class="initiale" aria-hidden="true"><?= initiale($offre['entreprise']) ?></div>
                <h1><?= h($offre['titre']) ?></h1>
                <p><?= h($offre['entreprise']) ?></p>
                <h2>Description du poste</h2>
                <p><?= nl2br(h($offre['description'])) ?></p>
            </article>

            <?php if ($proprietaire): ?>
                <section class="bloc">
                    <h2>Candidats (<?= count($candidats) ?>)</h2>
                    <?php if (!$candidats): ?><p>Aucun candidat pour le moment.</p><?php endif; ?>
                    <?php foreach ($candidats as $c): ?>
                        <div class="candidat">
                            <h3><?= h($c['nom']) ?></h3>
                            <p><?= $c['cv'] ? nl2br(h($c['cv'])) : 'CV non renseigné' ?></p>
                        </div>
                    <?php endforeach; ?>
                </section>
            <?php endif; ?>
        </div>

        <aside class="bloc">
            <dl>
                <div><dt>Lieu</dt><dd><?= h($offre['lieu']) ?></dd></div>
                <div><dt>Contrat</dt><dd><?= badge($offre['type_contrat']) ?></dd></div>
                <div><dt>Salaire</dt><dd><?= euros($offre['salaire']) ?></dd></div>
            </dl>
            <?php if (!$connecte): ?>
                <a class="btn" href="login.php">Se connecter pour postuler</a>
            <?php elseif ($dejaPostule): ?>
                <p class="ok">Candidature envoyée</p>
                <?= bouton_action('retirer.php', $offre['id'], 'Retirer ma candidature', 'btn danger') ?>
            <?php elseif (!$proprietaire): ?>
                <?= bouton_action('postuler.php', $offre['id'], 'Postuler') ?>
            <?php endif; ?>
            <?php if ($proprietaire): ?>
                <a class="btn clair" href="modifier_offre.php?id=<?= (int) $offre['id'] ?>">Modifier</a>
                <?= bouton_action('supprimer_offre.php', $offre['id'], 'Supprimer', 'btn danger', 'Supprimer définitivement cette offre ?') ?>
            <?php endif; ?>
        </aside>
    </div>
</div>
<?php include 'footer.php'; ?>
