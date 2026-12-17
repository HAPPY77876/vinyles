<?php
declare(strict_types=1);

namespace App\Repository;

use App\Core\Database;
use PDO;

/**
 * Requêtes SQL de la table bac_album : « Mon bac » des membres (F07, RG10).
 */
final class BacRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    /** @return int[] les ids des disques du bac d'un membre, du plus récent au plus ancien */
    public function idsAlbums(int $utilisateurId): array
    {
        $requete = $this->pdo->prepare('SELECT album_id FROM bac_album WHERE utilisateur_id = :id ORDER BY date_ajout DESC, album_id DESC');
        $requete->execute(['id' => $utilisateurId]);
        return array_map('intval', $requete->fetchAll(PDO::FETCH_COLUMN));
    }

    /** RG10 : INSERT IGNORE, un disque déjà présent n'est pas ajouté une seconde fois. */
    public function ajouter(int $utilisateurId, int $albumId): void
    {
        $requete = $this->pdo->prepare('INSERT IGNORE INTO bac_album (utilisateur_id, album_id) VALUES (:utilisateur, :album)');
        $requete->execute(['utilisateur' => $utilisateurId, 'album' => $albumId]);
    }

    public function retirer(int $utilisateurId, int $albumId): void
    {
        $requete = $this->pdo->prepare('DELETE FROM bac_album WHERE utilisateur_id = :utilisateur AND album_id = :album');
        $requete->execute(['utilisateur' => $utilisateurId, 'album' => $albumId]);
    }
}