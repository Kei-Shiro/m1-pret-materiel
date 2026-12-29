<?php
namespace App\Core;

use PDO;

class Database
{
    // Partagée par toute la classe : une seule ouverture par requête
    private static ?PDO $pdo = null;

    public static function connexion(): PDO
    {
        if (self::$pdo === null) {
            self::$pdo = new PDO('sqlite:' . DB_FILE);
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            self::$pdo->exec('PRAGMA foreign_keys = ON');
        }

        return self::$pdo;
    }

    // Windows refuse de supprimer une base encore ouverte : les tests ferment la connexion avant
    public static function fermer(): void
    {
        self::$pdo = null;
    }
}
