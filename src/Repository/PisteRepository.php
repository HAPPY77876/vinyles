<?php
declare(strict_types=1);

namespace App\Repository;

use App\Core\Database;
use App\Model\Piste;
use PDO;

/**
 * Requêtes SQL des tables piste et like_piste (F09, RG20).
 */
final class PisteRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    /** Une piste d'un disque publié, ou null. */
    public function trouverPubliee(int $id): ?Piste
    {
        $requete = $this->pdo->prepare('SELECT p.* FROM piste p JOIN album a ON a.id = p.album_id AND a.publie = TRUE WHERE p.id = :id');
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();
        return $ligne ? Piste::depuisLigne($ligne) : null;
    }

    /**
     * RG20 : un premier clic like le titre, un second clic retire le like.
     * @return bool true si le titre est maintenant liké
     */
    public function basculerLike(int $utilisateurId, int $pisteId): bool
    {
        $valeurs = ['utilisateur' => $utilisateurId, 'piste' => $pisteId];
        $requete = $this->pdo->prepare('DELETE FROM like_piste WHERE utilisateur_id = :utilisateur AND piste_id = :piste');
        $requete->execute($valeurs);
        if ($requete->rowCount() > 0) {
            return false;
        }
        $requete = $this->pdo->prepare('INSERT INTO like_piste (utilisateur_id, piste_id) VALUES (:utilisateur, :piste)');
        $requete->execute($valeurs);
        return true;
    }

    public function nombreLikes(int $pisteId): int
    {
        $requete = $this->pdo->prepare('SELECT COUNT(*) FROM like_piste WHERE piste_id = :piste');
        $requete->execute(['piste' => $pisteId]);
        return (int) $requete->fetchColumn();
    }

    /** @return int[] les pistes d'un disque likées par le membre */
    public function likeesParMembre(int $utilisateurId, int $albumId): array
    {
        $requete = $this->pdo->prepare(
            'SELECT l.piste_id FROM like_piste l JOIN piste p ON p.id = l.piste_id
              WHERE l.utilisateur_id = :utilisateur AND p.album_id = :album'
        );
        $requete->execute(['utilisateur' => $utilisateurId, 'album' => $albumId]);
        return array_map('intval', $requete->fetchAll(PDO::FETCH_COLUMN));
    }
}
