<?php
declare(strict_types=1);

namespace App\Repository;

use App\Core\Database;
use App\Model\Porte;
use PDO;

/**
 * Requêtes SQL de la table porte.
 */
final class PorteRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    /** @return Porte[] les portes publiées, dans l'ordre du hall (F03) */
    public function publiees(): array
    {
        $lignes = $this->pdo->query('SELECT * FROM porte WHERE publiee = TRUE ORDER BY ordre')->fetchAll();
        return array_map([Porte::class, 'depuisLigne'], $lignes);
    }

    public function trouverParSlug(string $slug): ?Porte
    {
        $requete = $this->pdo->prepare('SELECT * FROM porte WHERE slug = :slug');
        $requete->execute(['slug' => $slug]);
        $ligne = $requete->fetch();
        return $ligne ? Porte::depuisLigne($ligne) : null;
    }

    public function trouverParId(int $id): ?Porte
    {
        $requete = $this->pdo->prepare('SELECT * FROM porte WHERE id = :id');
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();
        return $ligne ? Porte::depuisLigne($ligne) : null;
    }

    /** @return Porte[] les portes publiées dont le nom contient le texte (F14) */
    public function rechercher(string $texte, int $limite = 5): array
    {
        $requete = $this->pdo->prepare('SELECT * FROM porte WHERE publiee = TRUE AND nom LIKE :texte ORDER BY ordre LIMIT ' . max(1, $limite));
        $requete->execute(['texte' => '%' . AlbumRepository::echapperLike($texte) . '%']);
        return array_map([Porte::class, 'depuisLigne'], $requete->fetchAll());
    }
}
