<?php
class ContactController extends Controller
{
    public function index(): void
    {
        $_SESSION['jeton'] ??= bin2hex(random_bytes(32));
        $saisie = ['nom' => '', 'email' => '', 'contenu' => ''];
        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            foreach ($saisie as $champ => $_) {
                $valeur = $_POST[$champ] ?? '';
                $saisie[$champ] = is_string($valeur) ? trim($valeur) : '';
            }
            $jeton = $_POST['jeton'] ?? '';

            if (!is_string($jeton) || !hash_equals($_SESSION['jeton'], $jeton)) {
                $erreurs[] = 'Le formulaire a expiré, renvoie-le.';
            }
            if ($saisie['nom'] === '') {
                $erreurs[] = 'Le nom est obligatoire.';
            }
            if (!filter_var($saisie['email'], FILTER_VALIDATE_EMAIL)) {
                $erreurs[] = "L'adresse e-mail n'est pas valide.";
            }
            if ($saisie['contenu'] === '') {
                $erreurs[] = 'Le message est vide.';
            }

            if (!$erreurs) {
                Message::enregistrer($saisie['nom'], $saisie['email'], $saisie['contenu']);
                // Redirection pour éviter un double envoi en actualisant
                header('Location: ?page=contact&envoye=1');
                exit;
            }
        }

        $this->afficher('contact/index', [
            'titrePage' => 'Contact',
            'saisie'    => $saisie,
            'erreurs'   => $erreurs,
            'envoye'    => isset($_GET['envoye']),
        ]);
    }
}
