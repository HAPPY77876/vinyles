<?php
declare(strict_types=1);

namespace App\Repository;

use App\Core\Database;
use PDO;

/**
 * Requêtes SQL du back-office pour les chiffres (A2) et les visites (A5).
 * Les visites sont anonymes : aucune requête ne les relie à un compte (CF5).
 */
final class StatistiqueRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    /** A2 : les chiffres du tableau de bord. */
    public function tableauDeBord(int $limite = 5): array
    {
        $limite = max(1, $limite);
        return [
            'visites'        => (int) $this->pdo->query('SELECT COUNT(*) FROM visite')->fetchColumn(),
            'visites_7_jours' => (int) $this->pdo->query('SELECT COUNT(*) FROM visite WHERE debut >= NOW() - INTERVAL 7 DAY')->fetchColumn(),
            'membres'        => (int) $this->pdo->query("SELECT COUNT(*) FROM utilisateur WHERE role = 'membre'")->fetchColumn(),
            'likes'          => (int) $this->pdo->query('SELECT COUNT(*) FROM like_piste')->fetchColumn(),
            'albums_en_bac'  => (int) $this->pdo->query('SELECT COUNT(*) FROM bac_album')->fetchColumn(),
            'avis_en_attente' => (int) $this->pdo->query("SELECT COUNT(*) FROM contribution WHERE statut = 'en_attente'")->fetchColumn(),
            'portes_plus_visitees' => $this->pdo->query(
                "SELECT p.id, p.nom, p.couleur, COUNT(e.id) AS entrees
                   FROM porte p LEFT JOIN evenement e ON e.porte_id = p.id AND e.type = 'entree_piece'
                  GROUP BY p.id ORDER BY entrees DESC, p.ordre"
            )->fetchAll(),
            'albums_plus_ecoutes' => $this->pdo->query(
                "SELECT a.id, a.titre, COUNT(e.id) AS ecoutes
                   FROM evenement e JOIN album a ON a.id = e.album_id
                  WHERE e.type = 'ecoute'
                  GROUP BY a.id ORDER BY ecoutes DESC, a.titre LIMIT $limite"
            )->fetchAll(),
            'albums_plus_dans_les_bacs' => $this->pdo->query(
                "SELECT a.id, a.titre, a.pochette_url, r.nom AS artiste, COUNT(*) AS bacs
                   FROM bac_album b JOIN album a ON a.id = b.album_id JOIN artiste r ON r.id = a.artiste_id
                  GROUP BY a.id ORDER BY bacs DESC, a.titre LIMIT $limite"
            )->fetchAll(),
            'notes_moyennes' => $this->pdo->query(
                "SELECT a.id, a.titre, ROUND(AVG(n.valeur), 1) AS moyenne, COUNT(*) AS nombre
                   FROM note n JOIN album a ON a.id = n.album_id
                  GROUP BY a.id ORDER BY moyenne DESC, nombre DESC LIMIT $limite"
            )->fetchAll(),
            'titres_plus_likes' => $this->pdo->query(
                "SELECT pi.id, pi.titre, a.titre AS album_titre, COUNT(*) AS likes
                   FROM like_piste l JOIN piste pi ON pi.id = l.piste_id JOIN album a ON a.id = pi.album_id
                  GROUP BY pi.id ORDER BY likes DESC, pi.titre LIMIT $limite"
            )->fetchAll(),
        ];
    }

    /** A5 : les dernières visites, avec les pièces vues et le nombre de disques écoutés. */
    public function visites(int $limite = 100): array
    {
        $lignes = $this->pdo->query(
            "SELECT v.id, v.mode, v.temps, v.debut, v.fin, h.libelle AS humeur,
                    (SELECT GROUP_CONCAT(DISTINCT p.nom ORDER BY p.ordre SEPARATOR ', ')
                       FROM evenement e JOIN porte p ON p.id = e.porte_id
                      WHERE e.visite_id = v.id AND e.type = 'entree_piece') AS pieces,
                    (SELECT COUNT(DISTINCT e.album_id) FROM evenement e
                      WHERE e.visite_id = v.id AND e.type = 'ecoute') AS albums_ecoutes
               FROM visite v JOIN humeur h ON h.id = v.humeur_id
              ORDER BY v.debut DESC, v.id DESC
              LIMIT " . max(1, $limite)
        )->fetchAll();

        return array_map(fn(array $ligne) => [
            'id'             => (int) $ligne['id'],
            'mode'           => $ligne['mode'],
            'humeur'         => $ligne['humeur'],
            'temps'          => $ligne['temps'],
            'debut'          => $ligne['debut'],
            'fin'            => $ligne['fin'],
            'pieces'         => $ligne['pieces'] !== null ? explode(', ', $ligne['pieces']) : [],
            'albums_ecoutes' => (int) $ligne['albums_ecoutes'],
        ], $lignes);
    }

    /** A5 : le parcours d'une visite, événement par événement, avec le nom de la pièce ou du disque. */
    public function detailVisite(int $id): ?array
    {
        $requete = $this->pdo->prepare(
            'SELECT v.id, v.mode, v.temps, v.debut, v.fin, h.libelle AS humeur
               FROM visite v JOIN humeur h ON h.id = v.humeur_id WHERE v.id = :id'
        );
        $requete->execute(['id' => $id]);
        $visite = $requete->fetch();
        if (!$visite) {
            return null;
        }
        $requete = $this->pdo->prepare(
            'SELECT e.type, e.date_heure, p.nom AS porte, a.titre AS album
               FROM evenement e
               LEFT JOIN porte p ON p.id = e.porte_id
               LEFT JOIN album a ON a.id = e.album_id
              WHERE e.visite_id = :id
              ORDER BY e.date_heure, e.id'
        );
        $requete->execute(['id' => $id]);
        $visite['id'] = (int) $visite['id'];
        $visite['evenements'] = $requete->fetchAll();
        return $visite;
    }
}