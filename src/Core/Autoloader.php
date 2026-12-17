<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Chargement automatique des classes (spl_autoload_register).
 * Une classe App\Core\Database est cherchée dans src/Core/Database.php,
 * App\Model\Album dans src/Model/Album.php, etc.
 */
final class Autoloader
{
    private const PREFIXE = 'App\\';

    public static function enregistrer(): void
    {
        spl_autoload_register([self::class, 'charger']);
    }

    private static function charger(string $classe): void
    {
        // On ne s'occupe que de nos classes
        if (!str_starts_with($classe, self::PREFIXE)) {
            return;
        }

        // App\Model\Album -> Model/Album.php
        $chemin = str_replace('\\', '/', substr($classe, strlen(self::PREFIXE)));
        $fichier = dirname(__DIR__) . '/' . $chemin . '.php';

        if (is_file($fichier)) {
            require $fichier;
        }
    }
}