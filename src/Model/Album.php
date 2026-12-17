<?php
declare(strict_types=1);

namespace App\Model;

/**
 * Un disque (appelé « album » dans la base) : un 45 tours d'un seul titre (RG03),
 * avec une seule humeur (RG04).
 */
final class Album implements \JsonSerializable
{
    /** @var Piste[] */
    private array $pistes = [];
    private ?Artiste $artiste = null;
    private ?float $noteMoyenne = null;
    private int $nombreNotes = 0;

    public function __construct(
        private int $id,
        private int $artisteId,
        private string $titre,
        private ?int $annee,
        private ?string $pochetteUrl,
        private ?string $histoire,
        private ?string $spotifyId,
        private Humeur $humeur,
        private bool $publie,
        private string $dateAjout,
    ) {
    }

    /** La ligne contient les colonnes de album et, jointes, celles de son humeur (humeur_libelle…). */
    public static function depuisLigne(array $ligne): self
    {
        $humeur = new Humeur(
            (int) $ligne['humeur_id'],
            $ligne['humeur_libelle'],
            isset($ligne['humeur_porte_conseillee_id']) ? (int) $ligne['humeur_porte_conseillee_id'] : null,
        );

        $album = new self(
            (int) $ligne['id'],
            (int) $ligne['artiste_id'],
            $ligne['titre'],
            $ligne['annee'] !== null ? (int) $ligne['annee'] : null,
            $ligne['pochette_url'],
            $ligne['histoire'],
            $ligne['spotify_id'],
            $humeur,
            (bool) $ligne['publie'],
            $ligne['date_ajout'],
        );

        if (array_key_exists('note_moyenne', $ligne)) {
            $album->setNotes(
                $ligne['note_moyenne'] !== null ? (float) $ligne['note_moyenne'] : null,
                (int) ($ligne['nombre_notes'] ?? 0)
            );
        }
        return $album;
    }

    public function getId(): int { return $this->id; }
    public function getArtisteId(): int { return $this->artisteId; }
    public function getTitre(): string { return $this->titre; }
    public function getAnnee(): ?int { return $this->annee; }
    public function getPochetteUrl(): ?string { return $this->pochetteUrl; }
    public function getHistoire(): ?string { return $this->histoire; }
    public function getSpotifyId(): ?string { return $this->spotifyId; }
    public function getHumeur(): Humeur { return $this->humeur; }
    public function estPublie(): bool { return $this->publie; }
    public function getDateAjout(): string { return $this->dateAjout; }

    public function getArtiste(): ?Artiste { return $this->artiste; }
    public function setArtiste(Artiste $artiste): void { $this->artiste = $artiste; }

    /** @return Piste[] */
    public function getPistes(): array { return $this->pistes; }

    /** @param Piste[] $pistes */
    public function setPistes(array $pistes): void { $this->pistes = $pistes; }

    public function setNotes(?float $moyenne, int $nombre): void
    {
        $this->noteMoyenne = $moyenne !== null ? round($moyenne, 1) : null;
        $this->nombreNotes = $nombre;
    }

    /** Moyenne des notes des visiteurs, ou null si personne n'a encore noté. */
    public function getNoteMoyenne(): ?float { return $this->noteMoyenne; }
    public function getNombreNotes(): int { return $this->nombreNotes; }

    /** RG15 : pochette, au moins une piste, son humeur et son lien Spotify. */
    public function estPubliable(): bool
    {
        return !empty($this->pochetteUrl)
            && $this->pistes !== []
            && $this->getLienSpotify() !== null;
        // L'humeur est toujours présente : elle est obligatoire dans le constructeur (RG04).
    }

    /** Publie le disque, seulement s'il est complet (A3 : « Publier » reste désactivé sinon). */
    public function publier(): void
    {
        if (!$this->estPubliable()) {
            throw new \DomainException('Il manque une pochette, une piste ou le lien Spotify pour publier ce disque.');
        }
        $this->publie = true;
    }

    /** Page Spotify du disque : celle de l'album s'il est connu, sinon celle de son titre (CF1). */
    public function getLienSpotify(): ?string
    {
        if ($this->spotifyId !== null) {
            return 'https://open.spotify.com/album/' . $this->spotifyId;
        }
        foreach ($this->pistes as $piste) {
            if ($piste->getLienSpotify() !== null) {
                return $piste->getLienSpotify();
            }
        }
        return null;
    }

    /**
     * Version envoyée au navigateur. En mode Écoute (RG06), pas d'histoire :
     * seulement la pochette, le lecteur et le titre.
     */
    public function versTableau(string $mode = 'curieux'): array
    {
        $donnees = [
            'id'           => $this->id,
            'titre'        => $this->titre,
            'annee'        => $this->annee,
            'pochette_url' => $this->pochetteUrl,
            'humeur'       => $this->humeur,
            'lien_spotify' => $this->getLienSpotify(),
            'pistes'       => $this->pistes,
            'note_moyenne' => $this->noteMoyenne,
            'nombre_notes' => $this->nombreNotes,
            'artiste'      => $this->artiste !== null
                ? ['id' => $this->artiste->getId(), 'nom' => $this->artiste->getNom(), 'porte_id' => $this->artiste->getPorteId()]
                : ['id' => $this->artisteId],
        ];

        if ($mode === 'curieux') {
            $donnees['histoire'] = $this->histoire;
            if ($this->artiste !== null) {
                $donnees['artiste']['biographie'] = $this->artiste->getBiographie();
                $donnees['artiste']['source']     = $this->artiste->getSource();
            }
        }
        return $donnees;
    }

    public function jsonSerialize(): array
    {
        return $this->versTableau('ecoute');
    }
}
