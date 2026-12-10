<?php
abstract class Controller
{
    public function __construct(protected array $config) {}

    protected function afficher(string $vue, array $donnees = []): void
    {
        $config = $this->config;
        extract($donnees);

        ob_start();
        require RACINE . "/app/views/$vue.php";
        $contenu = ob_get_clean();

        require RACINE . '/app/views/layout/gabarit.php';
    }
}
