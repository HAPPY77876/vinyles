<?php
declare(strict_types=1);

namespace App\Repository;

use App\Core\Database;
use App\Model\Artiste;
use PDO;

/**
 * Requêtes SQL de la table artiste.
 */
final class ArtisteRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    /** @return Artiste[] les artistes d'une porte, rangés par numéro de bac (1 à 5) */
    public function parPorte(int $porteId): array
    {
        $requete = $this->pdo->prepare('SELECT * FROM artiste WHERE porte_id = :porte ORDER BY numero_bac');
        $requete->execute(['porte' => $porteId]);
        return array_map([Artiste::class, 'depuisLigne'], $requete->fetchAll());
    }

    public function trouverParId(int $id): ?Artiste
    {
        $requete = $this->pdo->prepare('SELECT * FROM artiste WHERE id = :id');
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();
        return $ligne ? Artiste::depuisLigne($ligne) : null;
    }
}