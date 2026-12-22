<?php
require_once 'fonctions.php';
require_once 'connexion.php';

$erreur = '';
$nom = $email = $cv = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = is_string($_POST['nom'] ?? null) ? trim($_POST['nom']) : '';
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $mdp = is_string($_POST['mot_de_passe'] ?? null) ? $_POST['mot_de_passe'] : '';
    $cv = is_string($_POST['cv'] ?? null) ? trim($_POST['cv']) : '';

    if (!jeton_valide()) {
        $erreur = "La page a expiré. Veuillez réessayer.";
    } elseif ($nom === '' || $email === '' || $mdp === '') {
        $erreur = "Tous les champs obligatoires doivent être remplis.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "L'adresse email n'est pas valide.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $erreur = "Cet email est déjà utilisé.";
        } else {
            $hash = password_hash($mdp, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nom, email, mot_de_passe, cv) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nom, $email, $hash, $cv]);
            $nouvel_id = $pdo->lastInsertId();

            session_regenerate_id(true);
            $_SESSION['user_id'] = $nouvel_id;
            $_SESSION['user_nom'] = $nom;
            header('Location: offres.php');
            exit;
        }
    }
}

$titre_page = 'Créer un compte';
include 'header.php';
?>
<div class="bloc etroit">
    <h1>Créer un compte</h1>
    <?php if ($erreur): ?><p class="erreur" role="alert"><?= h($erreur) ?></p><?php endif; ?>
    <form class="formulaire" method="POST">
        <?= champ_jeton() ?>
        <div><label for="nom">Nom *</label><input type="text" id="nom" name="nom" value="<?= h($nom) ?>" maxlength="100" autocomplete="name" required></div>
        <div><label for="email">Email *</label><input type="email" id="email" name="email" value="<?= h($email) ?>" maxlength="150" autocomplete="email" required></div>
        <div><label for="mot_de_passe">Mot de passe *</label><input type="password" id="mot_de_passe" name="mot_de_passe" autocomplete="new-password" required></div>
        <div><label for="cv">CV (décrivez vos compétences)</label><textarea id="cv" name="cv" rows="5"><?= h($cv) ?></textarea></div>
        <button type="submit" class="btn">S'inscrire</button>
    </form>
    <p>Déjà un compte ? <a href="login.php">Se connecter</a></p>
</div>
<?php include 'footer.php'; ?>
