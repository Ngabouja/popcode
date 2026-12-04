<?php

declare(strict_types=1);

namespace App\Config;

use PDO;

final class Database
{
    private static ?PDO $connection = null;

    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            $dsn = getenv('DB_DSN');
            $user = getenv('DB_USER');
            $password = getenv('DB_PASSWORD');

            if (!$password) {
                $password = '';
            }

            if (!$dsn || !$user) {
                throw new \RuntimeException(
                    'Configurez les variables d’environnement DB_DSN, DB_USER et DB_PASSWORD.'
                );
            }

            self::$connection = new PDO($dsn, $user, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }

        return self::$connection;
    }
}
