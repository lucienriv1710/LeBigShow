<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

/** Connexion PDO en Singleton : une seule connexion partagée. */
class Database
{
    private static ?Database $instance = null;
    private PDO $connexion;

    private function __construct()
    {
        // Identifiants MAMP.
        $host = '127.0.0.1';
        $dbname = 'location_velo';
        $user = 'root';
        $pass = 'root';
        $charset = 'utf8mb4';
        $port = 8889;

        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=$charset";

        $this->connexion = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    }

    /** Crée l'instance au 1er appel, puis la réutilise. */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /** Retourne la connexion PDO. */
    public function getConnexion(): PDO
    {
        return $this->connexion;
    }
}
