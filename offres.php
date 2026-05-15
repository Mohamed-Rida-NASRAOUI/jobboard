<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'connexion.php';

$lieu = trim($_GET['lieu'] ?? '');
$type_contrat = trim($_GET['type_contrat'] ?? '');
$tri = $_GET['tri'] ?? '';

$sql = "SELECT offres.*, users.nom AS entreprise FROM offres JOIN users ON offres.user_id = users.id WHERE 1=1";
$params = [];

if ($lieu !== '') {
    $sql .= " AND offres.lieu LIKE ?";
    $params[] = '%' . $lieu . '%';
}

if ($type_contrat !== '') {
    $sql .= " AND offres.type_contrat = ?";
    $params[] = $type_contrat;
}

if ($tri === 'salaire_asc') {
    $sql .= " ORDER BY offres.salaire ASC";
} elseif ($tri === 'salaire_desc') {
    $sql .= " ORDER BY offres.salaire DESC";
} else {
    $sql .= " ORDER BY offres.created_at DESC";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$offres = $stmt->fetchAll();

include 'header.php';
?>

<h1>Offres d'emploi</h1>

<form method="GET">
    <input type="text" name="lieu" placeholder="Filtrer par lieu" value="<?= htmlspecialchars($lieu) ?>">

    <select name="type_contrat">
        <option value="">Tous les contrats</option>
        <?php foreach (['CDI','CDD','Freelance','Stage','Intérim'] as $type): ?>
            <option value="<?= $type ?>" <?= $type_contrat === $type ? 'selected' : '' ?>><?= $type ?></option>
        <?php endforeach; ?>
    </select>

    <select name="tri">
        <option value="">Trier par date (défaut)</option>
        <option value="salaire_asc" <?= $tri === 'salaire_asc' ? 'selected' : '' ?>>Salaire croissant</option>
        <option value="salaire_desc" <?= $tri === 'salaire_desc' ? 'selected' : '' ?>>Salaire décroissant</option>
    </select>

    <button type="submit">Filtrer</button>
    <a href="offres.php">Réinitialiser</a>
</form>

<?php if (empty($offres)): ?>
    <p>Aucune offre ne correspond à votre recherche.</p>
<?php else: ?>
    <?php foreach ($offres as $offre): ?>
        <div class="carte">
            <h2><?= htmlspecialchars($offre['titre']) ?></h2>
            <p><strong>Entreprise :</strong> <?= htmlspecialchars($offre['entreprise']) ?></p>
            <p><strong>Lieu :</strong> <?= htmlspecialchars($offre['lieu']) ?></p>
            <p><strong>Contrat :</strong> <?= htmlspecialchars($offre['type_contrat']) ?></p>
            <p><strong>Salaire :</strong> <?= htmlspecialchars($offre['salaire']) ?> €</p>
            <a href="offre.php?id=<?= $offre['id'] ?>">Voir l'offre</a>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

</main>
</body>
</html>