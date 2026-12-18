<?php
declare(strict_types=1);

namespace App\Model;

/**
 * Un avis ou un souvenir sur un disque (F10). Créé « en attente »,
 * publié seulement après validation par un admin (RG12, CF4).
 */
final class Contribution implements \JsonSerializable
{
    public const EN_ATTENTE = 'en_attente';
    public const VALIDEE    = 'validee';
    public const REFUSEE    = 'refusee';

    public function __construct(
        private ?int $id,
        private int $auteurId,
        private int $albumId,
        private string $type,
        private string $texte,
        private string $statut = self::EN_ATTENTE,
        private ?string $motifRefus = null,
        private ?string $dateCreation = null,
        private ?string $dateModeration = null,
        private ?int $moderateurId = null,
    ) {
        if (!in_array($type, ['avis', 'souvenir'], true)) {
            throw new \DomainException('Le type doit être « avis » ou « souvenir ».');
        }
        $longueur = mb_strlen(trim($texte));
        if ($longueur < 10 || $longueur > 500) {
            throw new \DomainException('Le texte doit faire entre 10 et 500 caractères.'); // RG12
        }
        $this->texte = trim($texte);
    }

    public static function depuisLigne(array $ligne): self
    {
        return new self(
            (int) $ligne['id'],
            (int) $ligne['utilisateur_id'],
            (int) $ligne['album_id'],
            $ligne['type'],
            $ligne['texte'],
            $ligne['statut'],
            $ligne['motif_refus'],
            $ligne['date_creation'],
            $ligne['date_moderation'],
            $ligne['moderateur_id'] !== null ? (int) $ligne['moderateur_id'] : null,
        );
    }

    public function getId(): ?int { return $this->id; }
    public function getAuteurId(): int { return $this->auteurId; }
    public function getAlbumId(): int { return $this->albumId; }
    public function getType(): string { return $this->type; }
    public function getTexte(): string { return $this->texte; }
    public function getStatut(): string { return $this->statut; }
    public function getMotifRefus(): ?string { return $this->motifRefus; }
    public function getDateCreation(): ?string { return $this->dateCreation; }
    public function getDateModeration(): ?string { return $this->dateModeration; }
    public function getModerateurId(): ?int { return $this->moderateurId; }

    /** A4 : un admin valide la contribution, qui devient publique. */
    public function valider(Utilisateur $moderateur): void
    {
        $this->verifierModerateur($moderateur);
        $this->statut         = self::VALIDEE;
        $this->motifRefus     = null;
        $this->moderateurId   = $moderateur->getId();
        $this->dateModeration = date('Y-m-d H:i:s');
    }

    /** A4, RG13 : un refus comporte toujours un motif, visible par l'auteur. */
    public function refuser(Utilisateur $moderateur, string $motif): void
    {
        $this->verifierModerateur($moderateur);
        if (trim($motif) === '') {
            throw new \DomainException('Le motif du refus est obligatoire.');
        }
        $this->statut         = self::REFUSEE;
        $this->motifRefus     = trim($motif);
        $this->moderateurId   = $moderateur->getId();
        $this->dateModeration = date('Y-m-d H:i:s');
    }

    /** CF4 : seules les contributions validées sont visibles par les autres visiteurs. */
    public function estPublique(): bool
    {
        return $this->statut === self::VALIDEE;
    }

    private function verifierModerateur(Utilisateur $moderateur): void
    {
        if (!$moderateur->estAdmin()) {
            throw new \DomainException('Seul un admin peut modérer.'); // RG17
        }
    }

    public function jsonSerialize(): array
    {
        return [
            'id'            => $this->id,
            'album_id'      => $this->albumId,
            'type'          => $this->type,
            'texte'         => $this->texte,
            'statut'        => $this->statut,
            'motif_refus'   => $this->motifRefus,
            'date_creation' => $this->dateCreation,
        ];
    }
}
