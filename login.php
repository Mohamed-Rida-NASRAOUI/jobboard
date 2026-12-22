<?php
require_once 'fonctions.php';
require_once 'connexion.php';

$erreur = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $mdp = is_string($_POST['mot_de_passe'] ?? null) ? $_POST['mot_de_passe'] : '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!jeton_valide()) {
        $erreur = "La page a expiré. Veuillez réessayer.";
    } elseif ($user && password_verify($mdp, $user['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nom'] = $user['nom'];
        header('Location: offres.php');
        exit;
    } else {
        $erreur = "Email ou mot de passe incorrect.";
    }
}

$titre_page = 'Se connecter';
include 'header.php';
?>
<div class="bloc etroit">
    <h1>Se connecter</h1>
    <?php if ($erreur): ?><p class="erreur" role="alert"><?= h($erreur) ?></p><?php endif; ?>
    <form class="formulaire" method="POST">
        <?= champ_jeton() ?>
        <div><label for="email">Email</label><input type="email" id="email" name="email" value="<?= h($email) ?>" autocomplete="email" required></div>
        <div><label for="mot_de_passe">Mot de passe</label><input type="password" id="mot_de_passe" name="mot_de_passe" autocomplete="current-password" required></div>
        <button type="submit" class="btn">Se connecter</button>
    </form>
    <p>Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p>
</div>
<?php include 'footer.php'; ?>
