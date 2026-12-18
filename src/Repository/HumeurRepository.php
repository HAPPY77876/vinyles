<?php
declare(strict_types=1);

namespace App\Repository;

use App\Core\Database;
use App\Model\Humeur;
use PDO;

/**
 * Requêtes SQL de la table humeur.
 */
final class HumeurRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    /** @return Humeur[] les 4 humeurs du comptoir */
    public function toutes(): array
    {
        $lignes = $this->pdo->query('SELECT * FROM humeur ORDER BY id')->fetchAll();
        return array_map([Humeur::class, 'depuisLigne'], $lignes);
    }

    public function trouverParId(int $id): ?Humeur
    {
        $requete = $this->pdo->prepare('SELECT * FROM humeur WHERE id = :id');
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();
        return $ligne ? Humeur::depuisLigne($ligne) : null;
    }
}