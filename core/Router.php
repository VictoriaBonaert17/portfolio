<?php
class Router
{
    // Liste blanche : page => [contrôleur, méthode]
    private const ROUTES = [
        'accueil' => ['AccueilController', 'index'],
        'projets' => ['ProjetController', 'index'],
        'projet'  => ['ProjetController', 'detail'],
        'contact' => ['ContactController', 'index'],
    ];

    public function __construct(private array $config) {}

    public function executer(mixed $page): void
    {
        if (!is_string($page) || !isset(self::ROUTES[$page])) {
            (new ErreurController($this->config))->introuvable();
            return;
        }
        [$controleur, $methode] = self::ROUTES[$page];
        (new $controleur($this->config))->$methode();
    }
}
