<?php
declare(strict_types=1);

namespace App\Model;

/**
 * Classe d'association Utilisateur ↔ Album : une note de 1 à 5 par album et par membre (RG11).
 */
final class Note implements \JsonSerializable
{
    public function __construct(
        private int $utilisateurId,
        private int $albumId,
        private int $valeur,
        private string $dateNote,
    ) {
        self::verifierValeur($valeur);
    }

    public static function depuisLigne(array $ligne): self
    {
        return new self((int) $ligne['utilisateur_id'], (int) $ligne['album_id'], (int) $ligne['valeur'], $ligne['date_note']);
    }

    public function getUtilisateurId(): int { return $this->utilisateurId; }
    public function getAlbumId(): int { return $this->albumId; }
    public function getValeur(): int { return $this->valeur; }
    public function getDateNote(): string { return $this->dateNote; }

    /** RG11 : le membre peut modifier sa note. */
    public function modifier(int $valeur): void
    {
        self::verifierValeur($valeur);
        $this->valeur   = $valeur;
        $this->dateNote = date('Y-m-d H:i:s');
    }

    private static function verifierValeur(int $valeur): void
    {
        if ($valeur < 1 || $valeur > 5) {
            throw new \DomainException('La note va de 1 à 5.');
        }
    }

    public function jsonSerialize(): array
    {
        return ['album_id' => $this->albumId, 'valeur' => $this->valeur, 'date_note' => $this->dateNote];
    }
}