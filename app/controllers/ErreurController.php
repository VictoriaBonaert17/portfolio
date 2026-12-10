<?php
class ErreurController extends Controller
{
    public function introuvable(): void
    {
        http_response_code(404);
        $this->afficher('erreur/404', ['titrePage' => 'Page introuvable']);
    }
}
