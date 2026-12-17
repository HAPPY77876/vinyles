<?php
declare(strict_types=1);

namespace App\Model;

/**
 * Un artiste = un bac (1 à 5) dans la pièce de sa porte (RG02).
 */
final class Artiste implements \JsonSerializable
{
    /** @var Album[] */
    private array $albums = [];

    public function __construct(
        private int $id,
        private int $porteId,
        private string $nom,
        private ?string $biographie,
        private int $numeroBac,
        private ?string $source,
    ) {
        if ($numeroBac < 1 || $numeroBac > 5) {
            throw new \DomainException('Le numéro de bac va de 1 à 5.');
        }
    }

    public static function depuisLigne(array $ligne): self
    {
        return new self(
            (int) $ligne['id'],
            (int) $ligne['porte_id'],
            $ligne['nom'],
            $ligne['biographie'],
            (int) $ligne['numero_bac'],
            $ligne['source'],
        );
    }

    public function getId(): int { return $this->id; }
    public function getPorteId(): int { return $this->porteId; }
    public function getNom(): string { return $this->nom; }
    public function getBiographie(): ?string { return $this->biographie; }
    public function getNumeroBac(): int { return $this->numeroBac; }
    public function getSource(): ?string { return $this->source; }

    /** @return Album[] */
    public function getAlbums(): array { return $this->albums; }

    /** @param Album[] $albums */
    public function setAlbums(array $albums): void { $this->albums = $albums; }

    /** RG16 : on ne supprime un artiste que s'il n'a plus d'album. */
    public function estSupprimable(): bool
    {
        return $this->albums === [];
    }

    public function jsonSerialize(): array
    {
        return [
            'id'         => $this->id,
            'porte_id'   => $this->porteId,
            'nom'        => $this->nom,
            'biographie' => $this->biographie,
            'numero_bac' => $this->numeroBac,
            'source'     => $this->source,
            'albums'     => $this->albums,
        ];
    }
}
