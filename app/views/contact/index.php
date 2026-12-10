<h1>Contact</h1>

<?php if ($envoye): ?>
    <p class="succes">Merci, ton message a bien été enregistré.</p>
<?php endif; ?>

<?php foreach ($erreurs as $erreur): ?>
    <p class="erreur"><?= e($erreur) ?></p>
<?php endforeach; ?>

<form method="post" action="?page=contact">
    <input type="hidden" name="jeton" value="<?= e($_SESSION['jeton']) ?>">
    <label>Nom
        <input name="nom" required maxlength="100" value="<?= e($saisie['nom']) ?>">
    </label>
    <label>E-mail
        <input type="email" name="email" required maxlength="150" value="<?= e($saisie['email']) ?>">
    </label>
    <label>Message
        <textarea name="contenu" rows="6" required maxlength="3000"><?= e($saisie['contenu']) ?></textarea>
    </label>
    <button class="bouton">Envoyer</button>
</form>
