<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titrePage) ?> – <?= e($config['nom']) ?></title>
    <link rel="stylesheet" href="css/style.css?v=<?= filemtime(RACINE . '/public/css/style.css') ?>">
</head>
<body>
    <header>
        <a class="logo" href="?page=accueil"><?= e($config['nom']) ?></a>
        <nav>
            <a href="?page=accueil">Accueil</a>
            <a href="?page=projets">Projets</a>
            <a href="?page=contact">Contact</a>
        </nav>
    </header>
    <main><?= $contenu ?></main>
    <footer>
        <a href="mailto:<?= e($config['email']) ?>"><?= e($config['email']) ?></a>
        <a href="<?= e($config['github']) ?>">GitHub</a>
    </footer>
    <script src="js/frise.js?v=<?= filemtime(RACINE . '/public/js/frise.js') ?>"></script>
    <script src="js/projets.js?v=<?= filemtime(RACINE . '/public/js/projets.js') ?>"></script>
</body>
</html>
