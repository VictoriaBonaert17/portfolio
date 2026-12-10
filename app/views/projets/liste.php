<div class="grille">
    <?php foreach ($projets as $p): ?>
        <a class="flip" data-fenetre="projet-<?= (int) $p['id'] ?>" href="?page=projet&amp;id=<?= (int) $p['id'] ?>">
            <span class="interieur">
                <span class="face avant">
                    <?php if ($images = lignes($p['images'] ?? '')): ?>
                        <img class="vignette" src="img/projets/<?= e(rawurlencode($images[0])) ?>" alt="">
                    <?php endif; ?>
                    <strong><?= e($p['titre']) ?></strong>
                    <small><?= e($p['technologies']) ?></small>
                </span>
                <span class="face arriere">
                    <span><?= e($p['resume']) ?></span>
                    <small>Cliquer pour en savoir plus →</small>
                </span>
            </span>
        </a>
    <?php endforeach; ?>
</div>

<!-- Une fenêtre par projet, ouverte par js/projets.js -->
<?php foreach ($projets as $projet): ?>
    <dialog class="fenetre" id="projet-<?= (int) $projet['id'] ?>">
        <form method="dialog"><button class="fermer" aria-label="Fermer">×</button></form>
        <h2><?= e($projet['titre']) ?></h2>
        <?php require RACINE . '/app/views/projets/rubriques.php'; ?>
    </dialog>
<?php endforeach; ?>
