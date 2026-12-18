<?php
declare(strict_types=1);

namespace App\Model;

/**
 * « Mon bac » d'un membre (F07) : sa sélection d'albums, réservée aux comptes (RG01).
 * Composition : le bac n'existe pas sans son propriétaire.
 */
final class Bac implements \JsonSerializable
{
    /** @var Album[] rangés par id */
    private array $albums = [];

    public function __construct(private Utilisateur $proprietaire)
    {
    }

    public function getProprietaire(): Utilisateur { return $this->proprietaire; }

    /** @return Album[] */
    public function getAlbums(): array { return array_values($this->albums); }

    public function contient(Album $album): bool
    {
        return isset($this->albums[$album->getId()]);
    }

    /** RG10 : un album ne peut être qu'une fois dans le bac. */
    public function ajouterAlbum(Album $album): void
    {
        if ($this->contient($album)) {
            throw new \DomainException('Ce disque est déjà dans ton bac.');
        }
        $this->albums[$album->getId()] = $album;
    }

    public function retirerAlbum(Album $album): void
    {
        unset($this->albums[$album->getId()]);
    }

    public function compter(): int
    {
        return count($this->albums);
    }

    public function jsonSerialize(): array
    {
        return ['nombre' => $this->compter(), 'albums' => $this->getAlbums()];
    }
}
