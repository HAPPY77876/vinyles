<?php
declare(strict_types=1);

namespace App\Model;

/**
 * Une porte du hall = un genre musical (RG02), avec ses 5 bacs d'artistes.
 */
final class Porte implements \JsonSerializable
{
    /** @var Artiste[] */
    private array $artistes = [];

    public function __construct(
        private int $id,
        private string $nom,
        private string $slug,
        private ?string $description,
        private string $couleur,
        private ?string $imageDecor,
        private int $ordre,
        private bool $publiee,
        private ?int $porteVoisineId = null,
    ) {
        // RG09 : une porte ne peut pas être sa propre voisine
        if ($porteVoisineId !== null && $porteVoisineId === $id) {
            throw new \DomainException('Une porte ne peut pas être sa propre voisine.');
        }
    }

    public static function depuisLigne(array $ligne): self
    {
        return new self(
            (int) $ligne['id'],
            $ligne['nom'],
            $ligne['slug'],
            $ligne['description'],
            $ligne['couleur'],
            $ligne['image_decor'],
            (int) $ligne['ordre'],
            (bool) $ligne['publiee'],
            $ligne['porte_voisine_id'] !== null ? (int) $ligne['porte_voisine_id'] : null,
        );
    }

    public function getId(): int { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getSlug(): string { return $this->slug; }
    public function getDescription(): ?string { return $this->description; }
    public function getCouleur(): string { return $this->couleur; }
    public function getImageDecor(): ?string { return $this->imageDecor; }
    public function getOrdre(): int { return $this->ordre; }
    public function estPubliee(): bool { return $this->publiee; }
    public function getPorteVoisineId(): ?int { return $this->porteVoisineId; }

    /** @return Artiste[] les artistes de la pièce, rangés par numéro de bac */
    public function getArtistes(): array { return $this->artistes; }

    /** @param Artiste[] $artistes */
    public function setArtistes(array $artistes): void
    {
        if (count($artistes) > 5) {
            throw new \DomainException('Une porte a au plus 5 bacs d\'artistes.');
        }
        usort($artistes, fn(Artiste $a, Artiste $b) => $a->getNumeroBac() <=> $b->getNumeroBac());
        $this->artistes = $artistes;
    }

    /** RG16 : on ne supprime une porte que si elle ne contient plus d'artiste. */
    public function estSupprimable(): bool
    {
        return $this->artistes === [];
    }

    public function jsonSerialize(): array
    {
        return [
            'id'               => $this->id,
            'nom'              => $this->nom,
            'slug'             => $this->slug,
            'description'      => $this->description,
            'couleur'          => $this->couleur,
            'image_decor'      => $this->imageDecor,
            'ordre'            => $this->ordre,
            'porte_voisine_id' => $this->porteVoisineId,
        ];
    }
}