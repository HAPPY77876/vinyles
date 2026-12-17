<?php
declare(strict_types=1);

namespace App\Core;

use App\Repository\UtilisateurRepository;

/**
 * Inscription, connexion, déconnexion et contrôle des rôles (cahier technique, 6.6).
 * L'id du membre connecté est gardé dans la session PHP.
 */
final class Auth
{
    /** Membre connecté, gardé en mémoire le temps de la requête */
    private static ?array $utilisateur = null;

    /** Inscription (F13) : règles du cahier technique 6.6, puis connexion directe. */
    public static function inscrire(string $pseudo, string $email, string $motDePasse): array
    {
        $pseudo = trim($pseudo);
        $email  = mb_strtolower(trim($email));

        if (mb_strlen($pseudo) < 3 || mb_strlen($pseudo) > 20) {
            throw new ErreurApi('Le pseudo doit faire entre 3 et 20 caractères.', 422);
        }
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new ErreurApi('L\'adresse e-mail n\'est pas valide.', 422);
        }
        if (strlen($motDePasse) < 8 || !preg_match('/\d/', $motDePasse)) {
            throw new ErreurApi('Le mot de passe doit faire au moins 8 caractères, dont 1 chiffre.', 422);
        }

        $depot = new UtilisateurRepository();
        if ($depot->pseudoExiste($pseudo)) {
            throw new ErreurApi('Ce pseudo est déjà pris.', 409);
        }
        if ($depot->emailExiste($email)) {
            throw new ErreurApi('Un compte existe déjà avec cette adresse e-mail.', 409);
        }

        // password_hash : bcrypt, jamais de mot de passe en clair
        $id = $depot->creer($pseudo, $email, password_hash($motDePasse, PASSWORD_BCRYPT));
        self::ouvrirSession($id);
        return self::versPublic($depot->trouverParId($id));
    }

    /** Connexion (F13) : même message d'erreur que l'e-mail existe ou non. */
    public static function connecter(string $email, string $motDePasse): array
    {
        $depot = new UtilisateurRepository();
        $utilisateur = $depot->trouverParEmail(mb_strtolower(trim($email)));

        if ($utilisateur === null) {
            throw new ErreurApi('E-mail ou mot de passe incorrect.', 401);
        }

        $bloque = $utilisateur['bloque_jusqu_a'];
        if ($bloque !== null && strtotime($bloque) > time()) {
            throw new ErreurApi('Trop d\'essais. Réessaie dans 15 minutes.', 429);
        }

        if (!password_verify($motDePasse, $utilisateur['mot_de_passe_hash'])) {
            $depot->enregistrerEchec((int) $utilisateur['id']);
            throw new ErreurApi('E-mail ou mot de passe incorrect.', 401);
        }

        $depot->reinitialiserEchecs((int) $utilisateur['id']);
        self::ouvrirSession((int) $utilisateur['id']);
        return self::versPublic($utilisateur);
    }

    public static function deconnecter(): void
    {
        Session::demarrer();
        unset($_SESSION['utilisateur_id']);
        session_regenerate_id(true);
        self::$utilisateur = null;
    }

    /** Le membre connecté, ou null pour un visiteur. */
    public static function utilisateur(): ?array
    {
        Session::demarrer();
        $id = $_SESSION['utilisateur_id'] ?? null;
        if ($id === null) {
            return null;
        }
        if (self::$utilisateur === null) {
            self::$utilisateur = (new UtilisateurRepository())->trouverParId((int) $id);
        }
        return self::$utilisateur;
    }

    /** Pour les routes réservées aux membres (RG01) : 401 si personne n'est connecté. */
    public static function exigerConnexion(): array
    {
        $utilisateur = self::utilisateur();
        if ($utilisateur === null) {
            throw new ErreurApi('Connecte-toi pour faire ça.', 401);
        }
        return $utilisateur;
    }

    /** Pour le back-office (RG17) : 403 si le rôle ne correspond pas. */
    public static function exigerRole(string $role): array
    {
        $utilisateur = self::exigerConnexion();
        if ($utilisateur['role'] !== $role) {
            throw new ErreurApi('Accès réservé.', 403);
        }
        return $utilisateur;
    }

    /** Ce qu'on peut envoyer au navigateur : jamais le hash ni l'e-mail. */
    public static function versPublic(array $utilisateur): array
    {
        return [
            'id'          => (int) $utilisateur['id'],
            'pseudo'      => $utilisateur['pseudo'],
            'role'        => $utilisateur['role'],
            'preferences' => [
                'mode'      => $utilisateur['mode_prefere'],
                'humeur_id' => $utilisateur['humeur_preferee_id'] !== null ? (int) $utilisateur['humeur_preferee_id'] : null,
                'temps'     => $utilisateur['temps_prefere'],
            ],
        ];
    }

    private static function ouvrirSession(int $id): void
    {
        Session::demarrer();
        session_regenerate_id(true); // nouvel identifiant de session à chaque connexion (6.6)
        $_SESSION['utilisateur_id'] = $id;
        self::$utilisateur = null;
    }
}