<?php
// Fonctions communes à toutes les pages.
if (session_status() === PHP_SESSION_NONE) session_start();

// Valeur en base => texte affiché
const CONTRATS = ['CDI' => 'CDI', 'CDD' => 'CDD', 'Freelance' => 'Freelance', 'Stage' => 'Stage', 'Interim' => 'Intérim'];

function h($texte) {
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

function euros($montant) {
    if ($montant === null || $montant === '') return 'Salaire non précisé';
    $decimales = fmod((float) $montant, 1) == 0 ? 0 : 2;
    return number_format((float) $montant, $decimales, ',', "\u{00A0}") . "\u{00A0}€";
}

function badge($contrat) {
    return '<span class="badge b-' . h(strtolower($contrat)) . '">' . h(CONTRATS[$contrat] ?? $contrat) . '</span>';
}

function initiale($nom) {
    return preg_match('/\S/u', (string) $nom, $lettre) ? h($lettre[0]) : '?';
}

function icone_lieu() {
    return '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M8 14.5S3 10 3 6.5a5 5 0 0 1 10 0C13 10 8 14.5 8 14.5z"/><circle cx="8" cy="6.5" r="1.7"/></svg>';
}

// Jeton CSRF : prouve que le formulaire vient bien de notre site.
function jeton() {
    if (empty($_SESSION['jeton'])) $_SESSION['jeton'] = bin2hex(random_bytes(32));
    return $_SESSION['jeton'];
}

function champ_jeton() {
    return '<input type="hidden" name="jeton" value="' . h(jeton()) . '">';
}

function jeton_valide() {
    return is_string($_POST['jeton'] ?? null) && hash_equals(jeton(), $_POST['jeton']);
}

function exiger_connexion() {
    if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
}

// Pour les actions (postuler, retirer, supprimer) : connexion, envoi par formulaire et jeton obligatoires.
function exiger_action() {
    exiger_connexion();
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !jeton_valide() || !ctype_digit((string) ($_POST['id'] ?? ''))) {
        header('Location: offres.php');
        exit;
    }
    return (int) $_POST['id'];
}

function bouton_action($page, $id, $texte, $classe = 'btn', $confirmation = '') {
    $confirmer = $confirmation ? ' onsubmit="return confirm(\'' . h($confirmation) . '\')"' : '';
    return '<form class="action" method="POST" action="' . h($page) . '"' . $confirmer . '>' . champ_jeton()
        . '<input type="hidden" name="id" value="' . (int) $id . '"><button class="' . h($classe) . '">' . h($texte) . '</button></form>';
}

// Lit le formulaire d'offre et renvoie [valeurs, erreur].
function lire_offre() {
    $o = [];
    foreach (['titre', 'description', 'salaire', 'lieu', 'type_contrat'] as $champ) {
        $o[$champ] = is_string($_POST[$champ] ?? null) ? trim($_POST[$champ]) : '';
    }
    $erreur = '';
    if (!jeton_valide()) $erreur = "La page a expiré. Veuillez réessayer.";
    elseif ($o['titre'] === '' || $o['description'] === '' || $o['lieu'] === '') $erreur = "Veuillez remplir tous les champs obligatoires.";
    elseif (!isset(CONTRATS[$o['type_contrat']])) $erreur = "Veuillez choisir un type de contrat.";
    elseif ($o['salaire'] !== '' && (!is_numeric($o['salaire']) || $o['salaire'] < 0 || $o['salaire'] > 99999999)) $erreur = "Le salaire n'est pas valide.";
    return [$o, $erreur];
}
