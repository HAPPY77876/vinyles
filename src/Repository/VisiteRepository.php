<?php
declare(strict_types=1);

namespace App\Repository;

use App\Core\Database;
use App\Model\Evenement;
use App\Model\Visite;
use PDO;

/**
 * Requêtes SQL des tables visite et evenement (F12, RG18).
 * Les visites sont anonymes : jamais reliées à un compte (CF5).
 */
final class VisiteRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    /** Enregistre une nouvelle visite et renvoie sa version avec id et date de début. */
    public function creer(Visite $visite): Visite
    {
        $requete = $this->pdo->prepare('INSERT INTO visite (jeton, mode, humeur_id, temps) VALUES (:jeton, :mode, :humeur, :temps)');
        $requete->execute([
            'jeton'  => $visite->getJeton(),
            'mode'   => $visite->getMode(),
            'humeur' => $visite->getHumeurId(),
            'temps'  => $visite->getTemps(),
        ]);
        return $this->trouverParJeton($visite->getJeton());
    }

    /** La visite et tous ses événements, dans l'ordre du parcours. */
    public function trouverParJeton(string $jeton): ?Visite
    {
        $requete = $this->pdo->prepare('SELECT * FROM visite WHERE jeton = :jeton');
        $requete->execute(['jeton' => $jeton]);
        $ligne = $requete->fetch();
        if (!$ligne) {
            return null;
        }
        $visite = Visite::depuisLigne($ligne);

        $requete = $this->pdo->prepare('SELECT * FROM evenement WHERE visite_id = :id ORDER BY date_heure, id');
        $requete->execute(['id' => $visite->getId()]);
        foreach ($requete->fetchAll() as $ligneEvenement) {
            $visite->enregistrer(Evenement::depuisLigne($ligneEvenement));
        }
        return $visite;
    }

    public function ajouterEvenement(Evenement $evenement): void
    {
        $requete = $this->pdo->prepare('INSERT INTO evenement (visite_id, type, porte_id, album_id) VALUES (:visite, :type, :porte, :album)');
        $requete->execute([
            'visite' => $evenement->getVisiteId(),
            'type'   => $evenement->getType()->value,
            'porte'  => $evenement->getPorteId(),
            'album'  => $evenement->getAlbumId(),
        ]);
    }

    /** Passage à la caisse : la visite est terminée (la première fois seulement). */
    public function terminer(int $visiteId): void
    {
        $requete = $this->pdo->prepare('UPDATE visite SET fin = NOW() WHERE id = :id AND fin IS NULL');
        $requete->execute(['id' => $visiteId]);
    }
}
