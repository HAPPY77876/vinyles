<?php
declare(strict_types=1);

namespace App\Model;

/**
 * Un compte du site : membre ou admin (RG01, RG17).
 * Le mot de passe n'est connu que sous forme hachée (password_hash).
 */
final class Utilisateur implements \JsonSerializable
{
    public const AVIS_MAX_PAR_JOUR = 10; // RG14

    public function __construct(
        private int $id,
        private string $pseudo,
        private string $email,
        private string $motDePasseHash,
        private string $role,
        private ?string $modePrefere,
        private ?int $humeurPrefereeId,
        private ?string $tempsPrefere,
        private string $dateInscription,
        private int $echecsConnexion,
        private ?string $bloqueJusquA,
    ) {
    }

    public static function depuisLigne(array $ligne): self
    {
        return new self(
            (int) $ligne['id'],
            $ligne['pseudo'],
            $ligne['email'],
            $ligne['mot_de_passe_hash'],
            $ligne['role'],
            $ligne['mode_prefere'],
            $ligne['humeur_preferee_id'] !== null ? (int) $ligne['humeur_preferee_id'] : null,
            $ligne['temps_prefere'],
            $ligne['date_inscription'],
            (int) $ligne['echecs_connexion'],
            $ligne['bloque_jusqu_a'],
        );
    }

    public function getId(): int { return $this->id; }
    public function getPseudo(): string { return $this->pseudo; }
    public function getEmail(): string { return $this->email; }
    public function getRole(): string { return $this->role; }
    public function getModePrefere(): ?string { return $this->modePrefere; }
    public function getHumeurPrefereeId(): ?int { return $this->humeurPrefereeId; }
    public function getTempsPrefere(): ?string { return $this->tempsPrefere; }
    public function getDateInscription(): string { return $this->dateInscription; }
    public function getEchecsConnexion(): int { return $this->echecsConnexion; }

    public function verifierMotDePasse(string $motDePasse): bool
    {
        return password_verify($motDePasse, $this->motDePasseHash);
    }

    public function estAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** 6.6 : bloqué 15 minutes après 5 échecs de connexion. */
    public function estBloque(): bool
    {
        return $this->bloqueJusquA !== null && strtotime($this->bloqueJusquA) > time();
    }

    /** F08, RG11 : crée la note du membre pour cet album. */
    public function noter(Album $album, int $valeur): Note
    {
        return new Note($this->id, $album->getId(), $valeur, date('Y-m-d H:i:s'));
    }

    /** F09, RG20 : le like à enregistrer (un second clic le retire, géré par le Repository). */
    public function likerPiste(Piste $piste): array
    {
        return ['utilisateur_id' => $this->id, 'piste_id' => $piste->getId()];
    }

    /** RG14 : au plus 10 avis ou souvenirs par jour. */
    public function peutContribuer(int $contributionsDuJour): bool
    {
        return $contributionsDuJour < self::AVIS_MAX_PAR_JOUR;
    }

    /** Ce qui peut partir vers le navigateur : jamais l'e-mail ni le hash. */
    public function jsonSerialize(): array
    {
        return [
            'id'          => $this->id,
            'pseudo'      => $this->pseudo,
            'role'        => $this->role,
            'preferences' => [
                'mode'      => $this->modePrefere,
                'humeur_id' => $this->humeurPrefereeId,
                'temps'     => $this->tempsPrefere,
            ],
        ];
    }
}