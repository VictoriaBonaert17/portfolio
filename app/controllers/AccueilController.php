<?php
class AccueilController extends Controller
{
    public function index(): void
    {
        $this->afficher('accueil/index', [
            'titrePage' => 'Accueil',
            'projets'   => Projet::tous(),
        ]);
    }
}
