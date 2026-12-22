<?php // Formulaire commun à la création et à la modification. Attend $offre, $erreur, $titre_page et $bouton. ?>
<div class="bloc etroit moyen">
    <h1><?= h($titre_page) ?></h1>
    <?php if ($erreur): ?><p class="erreur" role="alert"><?= h($erreur) ?></p><?php endif; ?>
    <form class="formulaire" method="POST">
        <?= champ_jeton() ?>
        <div><label for="titre">Titre *</label><input type="text" id="titre" name="titre" value="<?= h($offre['titre']) ?>" maxlength="200" required></div>
        <div><label for="description">Description *</label><textarea id="description" name="description" rows="7" required><?= h($offre['description']) ?></textarea></div>
        <div><label for="lieu">Lieu *</label><input type="text" id="lieu" name="lieu" value="<?= h($offre['lieu']) ?>" maxlength="100" required></div>
        <div class="deux">
            <div><label for="type_contrat">Type de contrat *</label>
                <select id="type_contrat" name="type_contrat">
                    <?php foreach (CONTRATS as $valeur => $texte): ?>
                        <option value="<?= $valeur ?>" <?= $offre['type_contrat'] === $valeur ? 'selected' : '' ?>><?= $texte ?></option>
                    <?php endforeach; ?>
                </select></div>
            <div><label for="salaire">Salaire annuel (€)</label><input type="number" id="salaire" name="salaire" min="0" step="0.01" value="<?= h($offre['salaire']) ?>"></div>
        </div>
        <button type="submit" class="btn"><?= h($bouton) ?></button>
    </form>
</div>
