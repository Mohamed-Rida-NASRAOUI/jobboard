<?php
include 'header.php';
require_once 'connexion.php';

if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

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
        $stmt = $pdo->prepare("INSERT INTO offres (titre, description, salaire, lieu, type_contrat, user_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$titre, $description, $salaire, $lieu, $type_contrat, $_SESSION['user_id']]);
        header('Location: offres.php');
        exit;
    }
}
?>

<h1>Publier une offre</h1>

<?php if ($erreur): ?>
    <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Titre *</label>
    <input type="text" name="titre" required>

    <label>Description *</label>
    <textarea name="description" rows="5" required></textarea>

    <label>Lieu *</label>
    <input type="text" name="lieu" required>

    <label>Salaire (€)</label>
    <input type="number" name="salaire" step="0.01">

    <label>Type de contrat *</label>
    <select name="type_contrat">
        <option>CDI</option>
        <option>CDD</option>
        <option>Freelance</option>
        <option>Stage</option>
        <option>Interim</option>
    </select>

    <button type="submit">Publier</button>
</form>

</main>
</body>
</html>