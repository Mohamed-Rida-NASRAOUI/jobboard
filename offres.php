<?php
require_once 'fonctions.php';
require_once 'connexion.php';

$lieu = is_string($_GET['lieu'] ?? null) ? trim($_GET['lieu']) : '';
$type_contrat = is_string($_GET['type_contrat'] ?? null) ? trim($_GET['type_contrat']) : '';
$tri = $_GET['tri'] ?? '';

$sql = "SELECT offres.*, users.nom AS entreprise FROM offres JOIN users ON offres.user_id = users.id WHERE 1=1";
$params = [];

if ($lieu !== '') {
    $sql .= " AND offres.lieu LIKE ?";
    $params[] = '%' . $lieu . '%';
}

if (isset(CONTRATS[$type_contrat])) {
    $sql .= " AND offres.type_contrat = ?";
    $params[] = $type_contrat;
}

if ($tri === 'salaire_asc') {
    $sql .= " ORDER BY offres.salaire ASC";
} elseif ($tri === 'salaire_desc') {
    $sql .= " ORDER BY offres.salaire DESC";
} else {
    $sql .= " ORDER BY offres.created_at DESC, offres.id DESC";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$offres = $stmt->fetchAll();
$nombre = count($offres);

$titre_page = "Offres d'emploi";
include 'header.php';
?>
<div class="banniere"><div class="large">
    <h1>Trouvez votre prochain emploi</h1>
    <p>CDI, CDD, stage, intérim ou freelance, partout en France.</p>
</div></div>

<div class="large">
    <form class="recherche" method="GET">
        <div>
            <label for="lieu">Lieu</label>
            <input type="text" id="lieu" name="lieu" placeholder="Toulouse, Paris…" value="<?= h($lieu) ?>">
        </div>
        <div>
            <label for="type_contrat">Contrat</label>
            <select id="type_contrat" name="type_contrat">
                <option value="">Tous</option>
                <?php foreach (CONTRATS as $valeur => $texte): ?>
                    <option value="<?= $valeur ?>" <?= $type_contrat === $valeur ? 'selected' : '' ?>><?= $texte ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="tri">Trier par</label>
            <select id="tri" name="tri">
                <option value="">Plus récentes</option>
                <option value="salaire_asc" <?= $tri === 'salaire_asc' ? 'selected' : '' ?>>Salaire croissant</option>
                <option value="salaire_desc" <?= $tri === 'salaire_desc' ? 'selected' : '' ?>>Salaire décroissant</option>
            </select>
        </div>
        <button type="submit" class="btn jaune">Rechercher</button>
    </form>

    <div class="resume">
        <h2><?= $nombre ?> offre<?= $nombre > 1 ? 's' : '' ?></h2>
        <?php if ($lieu !== '' || $type_contrat !== '' || $tri !== ''): ?><a href="offres.php">Réinitialiser</a><?php endif; ?>
    </div>

    <?php if (!$offres): ?>
        <div class="vide"><h3>Aucune offre trouvée</h3><p>Essayez une autre ville ou un autre contrat.</p></div>
    <?php else: ?>
        <ul class="offres">
        <?php foreach ($offres as $offre): ?>
            <li class="offre">
                <div class="initiale" aria-hidden="true"><?= initiale($offre['entreprise']) ?></div>
                <div>
                    <h3><a href="offre.php?id=<?= (int) $offre['id'] ?>"><?= h($offre['titre']) ?></a></h3>
                    <div class="infos">
                        <span><?= h($offre['entreprise']) ?></span>
                        <span class="lieu"><?= icone_lieu() ?><?= h($offre['lieu']) ?></span>
                        <?= badge($offre['type_contrat']) ?>
                    </div>
                </div>
                <div class="salaire"><?= euros($offre['salaire']) ?></div>
                <a class="btn" href="offre.php?id=<?= (int) $offre['id'] ?>" aria-label="Voir l'offre <?= h($offre['titre']) ?>">Voir l'offre</a>
            </li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
<?php include 'footer.php'; ?>
