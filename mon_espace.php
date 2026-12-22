<?php
require_once 'fonctions.php';
require_once 'connexion.php';
exiger_connexion();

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

$titre_page = 'Mon espace';
include 'header.php';
?>
<div class="large page">
    <h1>Mon espace</h1>

    <section class="bloc">
        <h2><?= h($user['nom']) ?></h2>
        <p><?= h($user['email']) ?></p>
        <h3>CV</h3>
        <p><?= $user['cv'] ? nl2br(h($user['cv'])) : 'Non renseigné' ?></p>
    </section>

    <div class="resume"><h2>Mes offres publiées (<?= count($mes_offres) ?>)</h2></div>
    <?php if (!$mes_offres): ?>
        <div class="vide"><p>Vous n'avez pas encore publié d'offre.</p><a class="btn" href="creer_offre.php">Publier une offre</a></div>
    <?php else: ?>
        <ul class="offres">
        <?php foreach ($mes_offres as $offre): ?>
            <li class="offre sans-initiale">
                <div>
                    <h3><a href="offre.php?id=<?= (int) $offre['id'] ?>"><?= h($offre['titre']) ?></a></h3>
                    <div class="infos">
                        <span class="lieu"><?= icone_lieu() ?><?= h($offre['lieu']) ?></span>
                        <?= badge($offre['type_contrat']) ?>
                        <span><?= (int) $offre['nb_candidats'] ?> candidat<?= $offre['nb_candidats'] > 1 ? 's' : '' ?></span>
                    </div>
                </div>
                <div class="actions">
                    <a class="btn clair" href="modifier_offre.php?id=<?= (int) $offre['id'] ?>">Modifier</a>
                    <?= bouton_action('supprimer_offre.php', $offre['id'], 'Supprimer', 'btn danger', 'Supprimer définitivement cette offre ?') ?>
                </div>
            </li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <div class="resume"><h2>Mes candidatures (<?= count($mes_candidatures) ?>)</h2></div>
    <?php if (!$mes_candidatures): ?>
        <div class="vide"><p>Vous n'avez postulé à aucune offre.</p><a class="btn" href="offres.php">Voir les offres</a></div>
    <?php else: ?>
        <ul class="offres">
        <?php foreach ($mes_candidatures as $c): ?>
            <li class="offre sans-initiale">
                <div>
                    <h3><a href="offre.php?id=<?= (int) $c['id'] ?>"><?= h($c['titre']) ?></a></h3>
                    <div class="infos">
                        <span><?= h($c['entreprise']) ?></span>
                        <span class="lieu"><?= icone_lieu() ?><?= h($c['lieu']) ?></span>
                        <?= badge($c['type_contrat']) ?>
                    </div>
                </div>
                <div class="actions"><?= bouton_action('retirer.php', $c['id'], 'Retirer ma candidature', 'btn danger') ?></div>
            </li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
<?php include 'footer.php'; ?>
