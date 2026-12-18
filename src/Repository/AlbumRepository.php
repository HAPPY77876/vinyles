<?php
declare(strict_types=1);

namespace App\Repository;

use App\Core\Database;
use App\Model\Album;
use App\Model\Artiste;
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

    // Comme SELECTION, avec en plus l'artiste du disque ; seulement les portes publiées
    private const SELECTION_ARTISTE = '
        SELECT a.*,
               h.libelle             AS humeur_libelle,
               h.porte_conseillee_id AS humeur_porte_conseillee_id,
               AVG(n.valeur)         AS note_moyenne,
               COUNT(n.valeur)       AS nombre_notes,
               r.porte_id   AS artiste_porte_id,
               r.nom        AS artiste_nom,
               r.biographie AS artiste_biographie,
               r.numero_bac AS artiste_numero_bac,
               r.source     AS artiste_source
          FROM album a
          JOIN humeur h     ON h.id = a.humeur_id
          JOIN artiste r    ON r.id = a.artiste_id
          JOIN porte p      ON p.id = r.porte_id AND p.publiee = TRUE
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

    /**
     * Back-office (A3) : tous les disques, publiés ou non, avec leurs pistes.
     * @return Album[]
     */
    public function tous(?int $artisteId = null): array
    {
        $requete = $this->pdo->prepare(self::SELECTION . '
             WHERE (:artiste IS NULL OR a.artiste_id = :artiste2)
             GROUP BY a.id
             ORDER BY a.artiste_id, a.id');
        $requete->execute(['artiste' => $artisteId, 'artiste2' => $artisteId]);
        $albums = array_map([Album::class, 'depuisLigne'], $requete->fetchAll());
        $this->chargerPistes($albums);
        return $albums;
    }

    /** Back-office : un disque, publié ou non, avec ses pistes. */
    public function trouver(int $id): ?Album
    {
        $requete = $this->pdo->prepare(self::SELECTION . ' WHERE a.id = :id GROUP BY a.id');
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

    /**
     * RG19 : les disques publiés les mieux notés, avec au moins 3 notes (F01, vitrine).
     * @return Album[]
     */
    public function mieuxNotes(int $limite = 6): array
    {
        $requete = $this->pdo->prepare(self::SELECTION_ARTISTE . '
             WHERE a.publie = TRUE
             GROUP BY a.id
            HAVING COUNT(n.valeur) >= 3
             ORDER BY AVG(n.valeur) DESC, COUNT(n.valeur) DESC, a.id
             LIMIT ' . max(1, $limite));
        $requete->execute();
        return $this->completer($requete->fetchAll());
    }

    /**
     * Un disque publié tiré au hasard, en dehors des portes et des disques exclus (RG08, RG09).
     * @param int[] $portesExclues
     * @param int[] $portesVisees  si non vide : seulement dans ces portes
     * @param int[] $albumsExclus
     */
    public function auHasard(array $portesExclues = [], array $portesVisees = [], array $albumsExclus = []): ?Album
    {
        $conditions = ['a.publie = TRUE'];
        $valeurs = [];
        foreach (['p.id NOT IN' => $portesExclues, 'p.id IN' => $portesVisees, 'a.id NOT IN' => $albumsExclus] as $colonne => $ids) {
            if ($ids !== []) {
                $conditions[] = $colonne . ' (' . implode(',', array_fill(0, count($ids), '?')) . ')';
                array_push($valeurs, ...array_map('intval', $ids));
            }
        }
        $requete = $this->pdo->prepare(self::SELECTION_ARTISTE . '
             WHERE ' . implode(' AND ', $conditions) . '
             GROUP BY a.id
             ORDER BY RAND()
             LIMIT 1');
        $requete->execute($valeurs);
        return $this->completer($requete->fetchAll())[0] ?? null;
    }

    /** @return Album[] les disques publiés dont le titre contient le texte (F14) */
    public function rechercher(string $texte, int $limite = 5): array
    {
        $requete = $this->pdo->prepare(self::SELECTION_ARTISTE . '
             WHERE a.publie = TRUE AND a.titre LIKE :texte
             GROUP BY a.id
             ORDER BY a.titre
             LIMIT ' . max(1, $limite));
        $requete->execute(['texte' => '%' . self::echapperLike($texte) . '%']);
        return $this->completer($requete->fetchAll());
    }

    /**
     * Garde seulement les ids de disques publiés, dans l'ordre reçu (bac gardé dans le navigateur).
     * @param int[] $ids
     * @return Album[]
     */
    public function publiesParIds(array $ids): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids), fn(int $id) => $id > 0)));
        if ($ids === []) {
            return [];
        }
        $requete = $this->pdo->prepare(self::SELECTION_ARTISTE . '
             WHERE a.publie = TRUE AND a.id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')
             GROUP BY a.id');
        $requete->execute($ids);
        return $this->completer($requete->fetchAll());
    }

    /** Échappe % et _ pour qu'un LIKE cherche le texte tel quel. */
    public static function echapperLike(string $texte): string
    {
        return addcslashes($texte, '%_\\');
    }

    /** Transforme les lignes en disques, avec leur artiste et leurs pistes. @return Album[] */
    private function completer(array $lignes): array
    {
        $albums = [];
        foreach ($lignes as $ligne) {
            $album = Album::depuisLigne($ligne);
            $album->setArtiste(Artiste::depuisLigne([
                'id'         => $ligne['artiste_id'],
                'porte_id'   => $ligne['artiste_porte_id'],
                'nom'        => $ligne['artiste_nom'],
                'biographie' => $ligne['artiste_biographie'],
                'numero_bac' => $ligne['artiste_numero_bac'],
                'source'     => $ligne['artiste_source'],
            ]));
            $albums[] = $album;
        }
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