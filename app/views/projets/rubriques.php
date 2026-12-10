<?php if (!empty($projet['technologies'])): ?>
    <p><strong>Technologies :</strong> <?= e($projet['technologies']) ?></p>
<?php endif; ?>

<?php
$rubriques = [
    'description' => 'Le projet',
    'contexte'    => 'Contexte',
    'mon_role'    => 'Mon rôle',
    'appris'      => "Ce que j'ai appris",
];
?>
<?php foreach ($rubriques as $colonne => $intitule): ?>
    <?php if (!empty($projet[$colonne])): ?>
        <h3><?= e($intitule) ?></h3>
        <p><?= nl2br(e($projet[$colonne])) ?></p>
    <?php endif; ?>
<?php endforeach; ?>

<?php foreach (lignes($projet['images'] ?? '') as $image): ?>
    <img class="capture" src="img/projets/<?= e(rawurlencode($image)) ?>" alt="Image du projet <?= e($projet['titre']) ?>" loading="lazy">
<?php endforeach; ?>

<?php if (lignes($projet['liens'] ?? '')): ?>
    <h3>Liens</h3>
    <ul>
        <?php foreach (lignes($projet['liens']) as $ligne): ?>
            <?php [$texte, $adresse] = array_pad(array_map('trim', explode('|', $ligne, 2)), 2, ''); ?>
            <?php // Seules les adresses web et les fichiers du dossier docs/ sont acceptés ?>
            <?php if (preg_match('#^(https?://|docs/)#i', $adresse)): ?>
                <li><a href="<?= e($adresse) ?>" target="_blank" rel="noopener"><?= e($texte) ?></a></li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
