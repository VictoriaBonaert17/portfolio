<?php
class Projet
{
    public static function tous(): array
    {
        return Database::connexion()->query('SELECT * FROM projet ORDER BY id')->fetchAll();
    }

    public static function trouver(int $id): ?array
    {
        $requete = Database::connexion()->prepare('SELECT * FROM projet WHERE id = ?');
        $requete->execute([$id]);
        return $requete->fetch() ?: null;
    }
}
