<?php
class Message
{
    public static function enregistrer(string $nom, string $email, string $contenu): void
    {
        Database::connexion()
            ->prepare('INSERT INTO message (nom, email, contenu) VALUES (?, ?, ?)')
            ->execute([$nom, $email, $contenu]);
    }
}
