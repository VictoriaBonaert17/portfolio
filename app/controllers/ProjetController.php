<?php
class ProjetController extends Controller
{
    public function index(): void
    {
        $this->afficher('projets/index', ['titrePage' => 'Projets', 'projets' => Projet::tous()]);
    }

    public function detail(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $projet = $id ? Projet::trouver($id) : null;

        if ($projet === null) {
            (new ErreurController($this->config))->introuvable();
            return;
        }
        $this->afficher('projets/detail', ['titrePage' => $projet['titre'], 'projet' => $projet]);
    }
}
