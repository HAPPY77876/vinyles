<?php
declare(strict_types=1);

namespace App\Repository;

use App\Core\Database;
use PDO;

/**
 * Requêtes SQL de la table utilisateur (requêtes préparées uniquement, C7).
 */
final class UtilisateurRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnexion();
    }

    public function trouverParId(int $id): ?array
    {
        $requete = $this->pdo->prepare('SELECT * FROM utilisateur WHERE id = :id');
        $requete->execute(['id' => $id]);
        return $requete->fetch() ?: null;
    }

    public function trouverParEmail(string $email): ?array
    {
        $requete = $this->pdo->prepare('SELECT * FROM utilisateur WHERE email = :email');
        $requete->execute(['email' => $email]);
        return $requete->fetch() ?: null;
    }

    public function pseudoExiste(string $pseudo): bool
    {
        $requete = $this->pdo->prepare('SELECT 1 FROM utilisateur WHERE pseudo = :pseudo');
        $requete->execute(['pseudo' => $pseudo]);
        return (bool) $requete->fetchColumn();
    }

    public function emailExiste(string $email): bool
    {
        return $this->trouverParEmail($email) !== null;
    }

    /** Crée un membre et renvoie son id. Le mot de passe arrive déjà haché. */
    public function creer(string $pseudo, string $email, string $hash): int
    {
        $requete = $this->pdo->prepare(
            'INSERT INTO utilisateur (pseudo, email, mot_de_passe_hash) VALUES (:pseudo, :email, :hash)'
        );
        $requete->execute(['pseudo' => $pseudo, 'email' => $email, 'hash' => $hash]);
        return (int) $this->pdo->lastInsertId();
    }

    /** Un échec de plus ; au 5e, le compte est bloqué 15 minutes (cahier technique, 6.6). */
    public function enregistrerEchec(int $id): void
    {
        $requete = $this->pdo->prepare(
            'UPDATE utilisateur
                SET bloque_jusqu_a   = IF(echecs_connexion + 1 >= 5, NOW() + INTERVAL 15 MINUTE, bloque_jusqu_a),
                    echecs_connexion = IF(echecs_connexion + 1 >= 5, 0, echecs_connexion + 1)
              WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
    }

    public function reinitialiserEchecs(int $id): void
    {
        $requete = $this->pdo->prepare(
            'UPDATE utilisateur SET echecs_connexion = 0, bloque_jusqu_a = NULL WHERE id = :id'
        );
        $requete->execute(['id' => $id]);
    }

    /** F02 : « Je connais la maison », réglages gardés dans le compte (null = pas de préférence). */
    public function enregistrerPreferences(int $id, ?string $mode, ?int $humeurId, ?string $temps): void
    {
        $requete = $this->pdo->prepare(
            'UPDATE utilisateur SET mode_prefere = :mode, humeur_preferee_id = :humeur, temps_prefere = :temps WHERE id = :id'
        );
        $requete->execute(['mode' => $mode, 'humeur' => $humeurId, 'temps' => $temps, 'id' => $id]);
    }

    /** CF5 : supprime le compte ; son bac, ses notes, ses likes et ses contributions partent avec (ON DELETE CASCADE). */
    public function supprimer(int $id): void
    {
        $requete = $this->pdo->prepare('DELETE FROM utilisateur WHERE id = :id');
        $requete->execute(['id' => $id]);
    }
}