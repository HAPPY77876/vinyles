<?php
declare(strict_types=1);

namespace App\Repository;

use App\Core\Database;
use App\Model\Contribution;
use PDO;

/**
 * Requêtes SQL de la table contribution : avis et souvenirs (F10, RG12, RG13, RG14).
 */
final class ContributionRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    /** Enregistre une contribution « en attente » et renvoie son id. */
    public function creer(Contribution $contribution): int
    {
        $requete = $this->pdo->prepare('INSERT INTO contribution (utilisateur_id, album_id, type, texte) VALUES (:auteur, :album, :type, :texte)');
        $requete->execute([
            'auteur' => $contribution->getAuteurId(),
            'album'  => $contribution->getAlbumId(),
            'type'   => $contribution->getType(),
            'texte'  => $contribution->getTexte(),
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function trouverParId(int $id): ?Contribution
    {
        $requete = $this->pdo->prepare('SELECT * FROM contribution WHERE id = :id');
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();
        return $ligne ? Contribution::depuisLigne($ligne) : null;
    }

    /** RG14 : nombre de contributions envoyées aujourd'hui par le membre. */
    public function compterAujourdhui(int $utilisateurId): int
    {
        $requete = $this->pdo->prepare('SELECT COUNT(*) FROM contribution WHERE utilisateur_id = :id AND date_creation >= CURDATE()');
        $requete->execute(['id' => $utilisateurId]);
        return (int) $requete->fetchColumn();
    }

    /** F13 : les contributions d'un membre, avec le titre du disque, des plus récentes aux plus anciennes. */
    public function parAuteur(int $utilisateurId): array
    {
        $requete = $this->pdo->prepare(
            'SELECT c.*, a.titre AS album_titre FROM contribution c JOIN album a ON a.id = c.album_id
              WHERE c.utilisateur_id = :id ORDER BY c.date_creation DESC, c.id DESC'
        );
        $requete->execute(['id' => $utilisateurId]);
        return array_map(
            fn(array $ligne) => Contribution::depuisLigne($ligne)->jsonSerialize() + ['album_titre' => $ligne['album_titre']],
            $requete->fetchAll()
        );
    }

    /** CF4 : les contributions validées d'un disque, avec le pseudo de l'auteur (fiche disque). */
    public function valideesParAlbum(int $albumId): array
    {
        $requete = $this->pdo->prepare(
            "SELECT c.type, c.texte, c.date_creation, u.pseudo FROM contribution c JOIN utilisateur u ON u.id = c.utilisateur_id
              WHERE c.album_id = :album AND c.statut = 'validee' ORDER BY c.date_creation DESC"
        );
        $requete->execute(['album' => $albumId]);
        return $requete->fetchAll();
    }

    /** A4 : les contributions d'un statut (en_attente par défaut), des plus anciennes aux plus récentes. */
    public function parStatut(string $statut): array
    {
        $requete = $this->pdo->prepare(
            'SELECT c.*, a.titre AS album_titre, u.pseudo AS auteur_pseudo
               FROM contribution c
               JOIN album a ON a.id = c.album_id
               JOIN utilisateur u ON u.id = c.utilisateur_id
              WHERE c.statut = :statut
              ORDER BY c.date_creation, c.id
              LIMIT 200'
        );
        $requete->execute(['statut' => $statut]);
        return array_map(
            fn(array $ligne) => Contribution::depuisLigne($ligne)->jsonSerialize()
                + ['album_titre' => $ligne['album_titre'], 'auteur' => $ligne['auteur_pseudo']],
            $requete->fetchAll()
        );
    }

    /** A4 : enregistre la décision de l'admin (statut, motif, date, modérateur). */
    public function enregistrerModeration(Contribution $contribution): void
    {
        $requete = $this->pdo->prepare(
            'UPDATE contribution
                SET statut = :statut, motif_refus = :motif, date_moderation = :date, moderateur_id = :moderateur
              WHERE id = :id'
        );
        $requete->execute([
            'statut'     => $contribution->getStatut(),
            'motif'      => $contribution->getMotifRefus(),
            'date'       => $contribution->getDateModeration(),
            'moderateur' => $contribution->getModerateurId(),
            'id'         => $contribution->getId(),
        ]);
    }

    /** A4 : le nombre de contributions de chaque statut (onglets de la modération, menu du back-office). */
    public function compterParStatut(): array
    {
        $compteurs = ['en_attente' => 0, 'validee' => 0, 'refusee' => 0];
        foreach ($this->pdo->query('SELECT statut, COUNT(*) AS nombre FROM contribution GROUP BY statut') as $ligne) {
            $compteurs[$ligne['statut']] = (int) $ligne['nombre'];
        }
        return $compteurs;
    }
}