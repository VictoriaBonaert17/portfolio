<?php
class Database
{
    private static ?PDO $pdo = null;

    public static function connexion(): PDO
    {
        if (self::$pdo === null) {
            self::$pdo = new PDO('sqlite:' . RACINE . '/data/portfolio.sqlite', null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            self::actualiser(self::$pdo);
        }
        return self::$pdo;
    }

    // Recharge schema.sql uniquement quand son contenu a changé
    private static function actualiser(PDO $pdo): void
    {
        $schema = file_get_contents(RACINE . '/data/schema.sql');
        $version = crc32($schema) & 0x7fffffff;

        if ((int) $pdo->query('PRAGMA user_version')->fetchColumn() !== $version) {
            $pdo->beginTransaction();
            $pdo->exec($schema);
            $pdo->exec("PRAGMA user_version = $version");
            $pdo->commit();
        }
    }
}
