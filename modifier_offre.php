<?php
include 'header.php';
require_once 'connexion.php';

if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: offres.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM offres WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$offre = $stmt->fetch();

if (!$offre) { echo "<p>Offre introuvable.</p>"; exit; }

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $salaire = $_POST['salaire'] ?: null;
    $lieu = trim($_POST['lieu']);
    $type_contrat = $_POST['type_contrat'];

    if (empty($titre) || empty($description) || empty($lieu)) {
        $erreur = "Veuillez remplir tous les champs obligatoires.";
    } else {
        $stmt = $pdo->prepare("UPDATE offres SET titre=?, description=?, salaire=?, lieu=?, type_contrat=? WHERE id=? AND user_id=?");
        $stmt->execute([$titre, $description, $salaire, $lieu, $type_contrat, $id, $_SESSION['user_id']]);
        header('Location: offre.php?id=' . $id);
        exit;
    }
}
?>

<h1>Modifier l'offre</h1>

<?php if ($erreur): ?>
    <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Titre *</label>
    <input type="text" name="titre" value="<?= htmlspecialchars($offre['titre']) ?>" required>

    <label>Description *</label>
    <textarea name="description" rows="5" required><?= htmlspecialchars($offre['description']) ?></textarea>

    <label>Lieu *</label>
    <input type="text" name="lieu" value="<?= htmlspecialchars($offre['lieu']) ?>" required>

    <label>Salaire (€)</label>
    <input type="number" name="salaire" step="0.01" value="<?= htmlspecialchars($offre['salaire']) ?>">

    <label>Type de contrat *</label>
    <select name="type_contrat">
        <?php foreach (['CDI','CDD','Freelance','Stage','Interim'] as $type): ?>
            <option <?= $offre['type_contrat'] === $type ? 'selected' : '' ?>><?= $type ?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Enregistrer</button>
</form>

</main>
</body>
</html>