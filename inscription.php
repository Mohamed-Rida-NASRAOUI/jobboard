<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'connexion.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $mdp = $_POST['mot_de_passe'];
    $cv = trim($_POST['cv']);

    if (empty($nom) || empty($email) || empty($mdp)) {
        $erreur = "Tous les champs obligatoires doivent être remplis.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $erreur = "Cet email est déjà utilisé.";
        } else {
            $hash = password_hash($mdp, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nom, email, mot_de_passe, cv) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nom, $email, $hash, $cv]);

            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['user_nom'] = $nom;
            header('Location: offres.php');
            exit;
        }
    }
}
?>
<?php include 'header.php'; ?>

<?php if ($erreur): ?>
    <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<h1>Créer un compte</h1>

<form method="POST">
    <label>Nom *</label>
    <input type="text" name="nom" required>

    <label>Email *</label>
    <input type="email" name="email" required>

    <label>Mot de passe *</label>
    <input type="password" name="mot_de_passe" required>

    <label>CV (décrivez vos compétences)</label>
    <textarea name="cv" rows="5"></textarea>

    <button type="submit">S'inscrire</button>
</form>
<p>Déjà un compte ? <a href="login.php">Se connecter</a></p>

</main>
</body>
</html>