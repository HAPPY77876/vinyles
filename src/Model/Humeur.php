<?php
declare(strict_types=1);

namespace App\Model;

/**
 * Une des 4 humeurs du comptoir (se poser, bosser, faire la fête, nostalgie).
 * Chaque humeur conseille une porte dans le hall (F03, RG05).
 */
final class Humeur implements \JsonSerializable
{
    private ?Porte $porteConseillee = null;

    public function __construct(
        private int $id,
        private string $libelle,
        private ?int $porteConseilleeId = null,
    ) {
    }

    /** Crée l'objet à partir d'une ligne de la table humeur. */
    public static function depuisLigne(array $ligne): self
    {
        return new self(
            (int) $ligne['id'],
            $ligne['libelle'],
            $ligne['porte_conseillee_id'] !== null ? (int) $ligne['porte_conseillee_id'] : null,
        );
    }

    public function getId(): int { return $this->id; }
    public function getLibelle(): string { return $this->libelle; }
    public function getPorteConseilleeId(): ?int { return $this->porteConseilleeId; }

    /** La porte mise en avant dans le hall pour cette humeur (chargée par le Repository). */
    public function getPorteConseillee(): ?Porte { return $this->porteConseillee; }

    public function setPorteConseillee(?Porte $porte): void
    {
        $this->porteConseillee   = $porte;
        $this->porteConseilleeId = $porte?->getId();
    }

    public function jsonSerialize(): array
    {
        return ['id' => $this->id, 'libelle' => $this->libelle, 'porte_conseillee_id' => $this->porteConseilleeId];
    }
}