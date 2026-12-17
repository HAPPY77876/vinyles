<?php
declare(strict_types=1);

namespace App\Model;

/**
 * Classe d'association de la visite (RG18) : une entrée dans une pièce ou une écoute,
 * avec sa date et son heure. Elle garde l'ordre et les répétitions du parcours.
 */
final class Evenement implements \JsonSerializable
{
    public function __construct(
        private ?int $id,
        private int $visiteId,
        private TypeEvenement $type,
        private ?int $porteId,
        private ?int $albumId,
        private string $dateHeure,
    ) {
        // Cohérence du type et de la cible (MariaDB ne permet pas ce CHECK, cf. schema.sql)
        if ($type === TypeEvenement::ENTREE_PIECE && ($porteId === null || $albumId !== null)) {
            throw new \DomainException('Une entrée en pièce désigne une porte, et seulement une porte.');
        }
        if ($type === TypeEvenement::ECOUTE && ($albumId === null || $porteId !== null)) {
            throw new \DomainException('Une écoute désigne un disque, et seulement un disque.');
        }
    }

    public static function depuisLigne(array $ligne): self
    {
        return new self(
            (int) $ligne['id'],
            (int) $ligne['visite_id'],
            TypeEvenement::from($ligne['type']),
            $ligne['porte_id'] !== null ? (int) $ligne['porte_id'] : null,
            $ligne['album_id'] !== null ? (int) $ligne['album_id'] : null,
            $ligne['date_heure'],
        );
    }

    public function getId(): ?int { return $this->id; }
    public function getVisiteId(): int { return $this->visiteId; }
    public function getType(): TypeEvenement { return $this->type; }
    public function getPorteId(): ?int { return $this->porteId; }
    public function getAlbumId(): ?int { return $this->albumId; }
    public function getDateHeure(): string { return $this->dateHeure; }

    public function jsonSerialize(): array
    {
        return [
            'type'       => $this->type->value,
            'porte_id'   => $this->porteId,
            'album_id'   => $this->albumId,
            'date_heure' => $this->dateHeure,
        ];
    }
}
