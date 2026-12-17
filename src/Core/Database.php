<?php
declare(strict_types=1);

namespace App\Core;

use PDO;

/**
 * Connexion unique à la base (patron singleton).
 * Utilisation : $pdo = Database::getInstance()->getConnexion();
 */
final class Database
{
    private static ?Database $instance = null;
    private PDO $pdo;

    // Constructeur privé : personne ne peut faire « new Database() »
    private function __construct()
    {
                // config.php (vrais accès, non versionné) ; à défaut, le modèle, valable pour XAMPP en local
        $dossier = dirname(__DIR__, 2) . '/config/';
        $config  = require (is_file($dossier . 'config.php') ? $dossier . 'config.php' : $dossier . 'config.example.php');

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $config['db_host'],
            $config['db_port'] ?? 3306,
            $config['db_name']
        );

        $this->pdo = new PDO($dsn, $config['db_user'], $config['db_pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // une erreur SQL lève une exception
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // résultats en tableaux associatifs
            PDO::ATTR_EMULATE_PREPARES   => false,                  // vraies requêtes préparées (C7)
        ]);
    }

    // Pas de copie ni de restauration d'un singleton
    private function __clone() {}

    public function __wakeup(): void
    {
        throw new \LogicException('Database ne peut pas être restaurée.');
    }

    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnexion(): PDO
    {
        return $this->pdo;
    }
}