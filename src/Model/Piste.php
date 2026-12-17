<?php
declare(strict_types=1);

namespace App\Model;

/**
 * Un titre d'un disque. Chez Vinyland, un disque est un 45 tours d'une seule piste (RG03).
 */
final class Piste implements \JsonSerializable
{
    public function __construct(
        private int $id,
        private int $albumId,
        private int $numero,
        private string $titre,
        private ?int $dureeS,
        private ?string $spotifyId,
    ) {
    }

    public static function depuisLigne(array $ligne): self
    {
        return new self(
            (int) $ligne['id'],
            (int) $ligne['album_id'],
            (int) $ligne['numero'],
            $ligne['titre'],
            $ligne['duree_s'] !== null ? (int) $ligne['duree_s'] : null,
            $ligne['spotify_id'],
        );
    }

    public function getId(): int { return $this->id; }
    public function getAlbumId(): int { return $this->albumId; }
    public function getNumero(): int { return $this->numero; }
    public function getTitre(): string { return $this->titre; }
    public function getDureeS(): ?int { return $this->dureeS; }
    public function getSpotifyId(): ?string { return $this->spotifyId; }

    /** Page Spotify du titre (CF1 : chaque disque renvoie vers sa page Spotify). */
    public function getLienSpotify(): ?string
    {
        return $this->spotifyId !== null ? 'https://open.spotify.com/track/' . $this->spotifyId : null;
    }

    /** Lecteur intégré, chargé au clic par lecteur.js (C3). */
    public function getLienLecteur(): ?string
    {
        return $this->spotifyId !== null ? 'https://open.spotify.com/embed/track/' . $this->spotifyId : null;
    }

    public function jsonSerialize(): array
    {
        return [
            'id'           => $this->id,
            'numero'       => $this->numero,
            'titre'        => $this->titre,
            'duree_s'      => $this->dureeS,
            'spotify_id'   => $this->spotifyId,
            'lien_spotify' => $this->getLienSpotify(),
            'lien_lecteur' => $this->getLienLecteur(),
        ];
    }
}