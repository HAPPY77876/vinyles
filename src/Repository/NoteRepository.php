<?php
declare(strict_types=1);

namespace App\Repository;

use App\Core\Database;
use App\Model\Note;
use PDO;

/**
 * Requêtes SQL de la table note (F08, RG11).
 */
final class NoteRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    public function trouver(int $utilisateurId, int $albumId): ?Note
    {
        $requete = $this->pdo->prepare('SELECT * FROM note WHERE utilisateur_id = :utilisateur AND album_id = :album');
        $requete->execute(['utilisateur' => $utilisateurId, 'album' => $albumId]);
        $ligne = $requete->fetch();
        return $ligne ? Note::depuisLigne($ligne) : null;
    }

    /** RG11 : une seule note par membre et par disque ; une nouvelle note remplace l'ancienne. */
    public function enregistrer(Note $note): void
    {
        $requete = $this->pdo->prepare(
            'INSERT INTO note (utilisateur_id, album_id, valeur, date_note) VALUES (:utilisateur, :album, :valeur, :date)
             ON DUPLICATE KEY UPDATE valeur = VALUES(valeur), date_note = VALUES(date_note)'
        );
        $requete->execute([
            'utilisateur' => $note->getUtilisateurId(),
            'album'       => $note->getAlbumId(),
            'valeur'      => $note->getValeur(),
            'date'        => $note->getDateNote(),
        ]);
    }

    /** @return array{moyenne: ?float, nombre: int} */
    public function resume(int $albumId): array
    {
        $requete = $this->pdo->prepare('SELECT AVG(valeur) AS moyenne, COUNT(*) AS nombre FROM note WHERE album_id = :album');
        $requete->execute(['album' => $albumId]);
        $ligne = $requete->fetch();
        return [
            'moyenne' => $ligne['moyenne'] !== null ? round((float) $ligne['moyenne'], 1) : null,
            'nombre'  => (int) $ligne['nombre'],
        ];
    }
}