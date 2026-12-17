<?php
declare(strict_types=1);

namespace App\Repository;

use App\Core\Database;
use App\Core\ErreurApi;
use PDO;
use PDOException;

/**
 * Requêtes SQL du back-office pour le catalogue (A3) : portes, artistes, albums et pistes.
 * Les noms de table et de colonnes viennent seulement de la liste blanche de CatalogueAdminApi,
 * jamais du navigateur ; les valeurs passent toujours par des requêtes préparées.
 */
final class CatalogueAdminRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    /**
     * @param array<string, int|string|null> $filtres colonne => valeur (ex. ['porte_id' => 1])
     * @return array[] les lignes, triées
     */
    public function lister(string $table, array $filtres, string $tri): array
    {
        $conditions = [];
        foreach (array_keys($filtres) as $colonne) {
            $conditions[] = "$colonne = :$colonne";
        }
        $where = $conditions !== [] ? ' WHERE ' . implode(' AND ', $conditions) : '';
        $requete = $this->pdo->prepare("SELECT * FROM $table$where ORDER BY $tri");
        $requete->execute($filtres);
        return $requete->fetchAll();
    }

    public function trouver(string $table, int $id): ?array
    {
        $requete = $this->pdo->prepare("SELECT * FROM $table WHERE id = :id");
        $requete->execute(['id' => $id]);
        return $requete->fetch() ?: null;
    }

    /** @param array<string, mixed> $valeurs colonne => valeur */
    public function creer(string $table, array $valeurs): int
    {
        $colonnes = array_keys($valeurs);
        $requete = $this->pdo->prepare(
            "INSERT INTO $table (" . implode(', ', $colonnes) . ') VALUES (:' . implode(', :', $colonnes) . ')'
        );
        $this->executer($requete, $valeurs);
        return (int) $this->pdo->lastInsertId();
    }

    /** @param array<string, mixed> $valeurs colonne => valeur */
    public function modifier(string $table, int $id, array $valeurs): void
    {
        if ($valeurs === []) {
            return;
        }
        $morceaux = array_map(fn(string $colonne) => "$colonne = :$colonne", array_keys($valeurs));
        $requete = $this->pdo->prepare("UPDATE $table SET " . implode(', ', $morceaux) . ' WHERE id = :id');
        $this->executer($requete, $valeurs + ['id' => $id]);
    }

    public function supprimer(string $table, int $id): void
    {
        $requete = $this->pdo->prepare("DELETE FROM $table WHERE id = :id");
        $this->executer($requete, ['id' => $id]);
    }

    public function changerPublication(int $albumId, bool $publie): void
    {
        $requete = $this->pdo->prepare('UPDATE album SET publie = :publie WHERE id = :id');
        $requete->execute(['publie' => (int) $publie, 'id' => $albumId]);
    }

    /** Traduit les refus de la base (doublon, lien cassé) en messages clairs. */
    private function executer(\PDOStatement $requete, array $valeurs): void
    {
        try {
            $requete->execute($valeurs);
        } catch (PDOException $erreur) {
            if ($erreur->getCode() === '23000') {
                $message = str_contains($erreur->getMessage(), 'Duplicate')
                    ? 'Cette valeur est déjà utilisée (nom, slug ou numéro de bac).'
                    : 'Impossible : cet élément est encore lié à un autre (RG16).';
                throw new ErreurApi($message, 409);
            }
            if ($erreur->getCode() === '22001' || $erreur->getCode() === 'HY000') {
                throw new ErreurApi('Une valeur est trop longue ou invalide.', 422);
            }
            throw $erreur;
        }
    }
}