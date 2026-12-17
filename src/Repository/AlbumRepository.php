<?php
declare(strict_types=1);

namespace App\Repository;

use App\Core\Database;
use App\Model\Album;
use App\Model\Piste;
use PDO;

/**
 * Requêtes SQL de la table album (les disques), avec leur humeur, leurs pistes et leur note moyenne.
 */
final class AlbumRepository
{
    private PDO $pdo;

    // Colonnes communes : l'album, son humeur et ses notes (moyenne et nombre)
    private const SELECTION = '
        SELECT a.*,
               h.libelle             AS humeur_libelle,
               h.porte_conseillee_id AS humeur_porte_conseillee_id,
               AVG(n.valeur)         AS note_moyenne,
               COUNT(n.valeur)       AS nombre_notes
          FROM album a
          JOIN humeur h     ON h.id = a.humeur_id
          LEFT JOIN note n  ON n.album_id = a.id';

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    /** Un disque publié, avec ses pistes (F06). null s'il n'existe pas ou n'est pas publié. */
    public function trouverPublie(int $id): ?Album
    {
        $requete = $this->pdo->prepare(self::SELECTION . ' WHERE a.id = :id AND a.publie = TRUE GROUP BY a.id');
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();
        if (!$ligne) {
            return null;
        }
        $album = Album::depuisLigne($ligne);
        $this->chargerPistes([$album]);
        return $album;
    }

    /** @return Album[] les disques publiés d'une porte, rangés par artiste */
    public function publiesParPorte(int $porteId): array
    {
        $requete = $this->pdo->prepare(self::SELECTION . '
              JOIN artiste r ON r.id = a.artiste_id
             WHERE r.porte_id = :porte AND a.publie = TRUE
             GROUP BY a.id
             ORDER BY r.numero_bac, a.id');
        $requete->execute(['porte' => $porteId]);
        $albums = array_map([Album::class, 'depuisLigne'], $requete->fetchAll());
        $this->chargerPistes($albums);
        return $albums;
    }

    /** Ajoute leurs pistes aux disques, en une seule requête. @param Album[] $albums */
    private function chargerPistes(array $albums): void
    {
        if ($albums === []) {
            return;
        }
        $ids = array_map(fn(Album $album) => $album->getId(), $albums);
        $marques = implode(',', array_fill(0, count($ids), '?'));
        $requete = $this->pdo->prepare("SELECT * FROM piste WHERE album_id IN ($marques) ORDER BY album_id, numero");
        $requete->execute($ids);

        $pistes = [];
        foreach ($requete->fetchAll() as $ligne) {
            $pistes[(int) $ligne['album_id']][] = Piste::depuisLigne($ligne);
        }
        foreach ($albums as $album) {
            $album->setPistes($pistes[$album->getId()] ?? []);
        }
    }
}