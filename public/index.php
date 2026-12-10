<?php
// Point d'entrée unique (front controller)
declare(strict_types=1);

session_start();

define('RACINE', dirname(__DIR__));

// Chargement automatique des classes
spl_autoload_register(function (string $classe): void {
    foreach (['core', 'app/controllers', 'app/models'] as $dossier) {
        $fichier = RACINE . "/$dossier/$classe.php";
        if (is_file($fichier)) {
            require $fichier;
            return;
        }
    }
});

require RACINE . '/core/helpers.php';
$config = require RACINE . '/config/config.php';

(new Router($config))->executer($_GET['page'] ?? 'accueil');
