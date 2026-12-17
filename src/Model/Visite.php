<?php
declare(strict_types=1);

namespace App\Model;

/**
 * Une visite du magasin, identifiée par un jeton aléatoire et jamais reliée à un compte (CF5).
 * Elle garde ses événements (composition) pour le récap de la caisse (F12, RG18).
 */
final class Visite implements \JsonSerializable
{
    /** @var Evenement[] dans l'ordre du parcours */
    private array $evenements = [];

    public function __construct(
        private ?int $id,
        private string $jeton,
        private string $mode,
        private int $humeurId,
        private string $temps,
        private string $debut,
        private ?string $fin = null,
    ) {
        if (!in_array($mode, ['ecoute', 'curieux'], true)) {
            throw new \DomainException('Le mode doit être « ecoute » ou « curieux ».');
        }
        if (!in_array($temps, ['rapide', 'flanerie'], true)) {
            throw new \DomainException('Le temps doit être « rapide » ou « flanerie ».');
        }
    }

    public static function depuisLigne(array $ligne): self
    {
        return new self(
            (int) $ligne['id'],
            $ligne['jeton'],
            $ligne['mode'],
            (int) $ligne['humeur_id'],
            $ligne['temps'],
            $ligne['debut'],
            $ligne['fin'],
        );
    }

    public function getId(): ?int { return $this->id; }
    public function getJeton(): string { return $this->jeton; }
    public function getMode(): string { return $this->mode; }
    public function getHumeurId(): int { return $this->humeurId; }
    public function getTemps(): string { return $this->temps; }
    public function getDebut(): string { return $this->debut; }
    public function getFin(): ?string { return $this->fin; }

    /** @return Evenement[] */
    public function getEvenements(): array { return $this->evenements; }

    public function enregistrer(Evenement $evenement): void
    {
        $this->evenements[] = $evenement;
    }

    /** @return int[] les portes visitées, sans doublon, dans l'ordre de la première entrée */
    public function getPortesVisitees(): array
    {
        $portes = [];
        foreach ($this->evenements as $evenement) {
            if ($evenement->getType() === TypeEvenement::ENTREE_PIECE && !in_array($evenement->getPorteId(), $portes, true)) {
                $portes[] = $evenement->getPorteId();
            }
        }
        return $portes;
    }

    /**
     * RG09 : genre du jour = la pièce où le visiteur est entré le plus souvent,
     * et en cas d'égalité, la dernière visitée.
     */
    public function getPorteDuJour(): ?int
    {
        $compte = [];
        $derniere = [];
        foreach ($this->evenements as $rang => $evenement) {
            if ($evenement->getType() === TypeEvenement::ENTREE_PIECE) {
                $porte = $evenement->getPorteId();
                $compte[$porte]   = ($compte[$porte] ?? 0) + 1;
                $derniere[$porte] = $rang;
            }
        }
        if ($compte === []) {
            return null;
        }
        $meilleure = null;
        foreach ($compte as $porte => $nombre) {
            if ($meilleure === null
                || $nombre > $compte[$meilleure]
                || ($nombre === $compte[$meilleure] && $derniere[$porte] > $derniere[$meilleure])) {
                $meilleure = $porte;
            }
        }
        return $meilleure;
    }

    /** @return int[] les disques écoutés, sans doublon */
    public function getAlbumsEcoutes(): array
    {
        $albums = [];
        foreach ($this->evenements as $evenement) {
            if ($evenement->getType() === TypeEvenement::ECOUTE && !in_array($evenement->getAlbumId(), $albums, true)) {
                $albums[] = $evenement->getAlbumId();
            }
        }
        return $albums;
    }

    /** F12 : le récap affiché à la caisse (les noms sont ajoutés par l'API). */
    public function getRecap(): array
    {
        return [
            'portes_visitees' => $this->getPortesVisitees(),
            'albums_ecoutes'  => count($this->getAlbumsEcoutes()),
            'porte_du_jour'   => $this->getPorteDuJour(),
            'humeur_id'       => $this->humeurId,
        ];
    }

    public function jsonSerialize(): array
    {
        return ['jeton' => $this->jeton, 'mode' => $this->mode, 'humeur_id' => $this->humeurId, 'temps' => $this->temps];
    }
}