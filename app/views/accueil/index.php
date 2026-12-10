<section class="intro">
    <h1><?= e($config['titre']) ?></h1>
    <p><?= e($config['presentation']) ?></p>
    <a class="bouton" href="?page=contact">Me contacter</a>
</section>

<h2>Compétences</h2>
<div class="grille">
    <?php foreach ($config['competences'] as $domaine => $liste): ?>
        <div>
            <h3><?= e($domaine) ?></h3>
            <p><?= e(implode(' · ', $liste)) ?></p>
        </div>
    <?php endforeach; ?>
</div>

<h2>Projets</h2>
<?php require RACINE . '/app/views/projets/liste.php'; ?>

<h2>Expériences et engagements</h2>
<?php foreach ($config['experiences'] as $x): ?>
    <article class="experience">
        <small><?= e($x['periode']) ?></small>
        <h3><?= e($x['titre']) ?></h3>
        <p><?= e($x['detail']) ?></p>
    </article>
<?php endforeach; ?>

<h2>Centres d'intérêt</h2>
<div class="grille">
    <?php foreach ($config['interets'] as $nom => $texte): ?>
        <div>
            <h3><?= e($nom) ?></h3>
            <p><?= e($texte) ?></p>
        </div>
    <?php endforeach; ?>
</div>

<h2>Parcours académique</h2>
<ol class="frise">
    <?php foreach (array_reverse($config['parcours']) as $etape): ?>
        <li>
            <span class="date"><?= e($etape['periode']) ?></span>
            <div class="bloc">
                <h3><?= e($etape['titre']) ?></h3>
                <p><?= nl2br(e($etape['detail'])) ?></p>
            </div>
        </li>
    <?php endforeach; ?>
</ol>
