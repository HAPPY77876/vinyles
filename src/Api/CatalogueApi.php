<?php
declare(strict_types=1);

namespace App\Api;

use App\Core\Auth;
use App\Core\ErreurApi;
use App\Model\Album;
use App\Model\Humeur;
use App\Repository\AlbumRepository;
use App\Repository\ArtisteRepository;
use App\Repository\ContributionRepository;
use App\Repository\HumeurRepository;
use App\Repository\NoteRepository;
use App\Repository\PisteRepository;
use App\Repository\PorteRepository;

/**
 * Routes publiques du catalogue (cahier technique, 6.5) : hall, pièces et fiche disque.
 */
final class CatalogueApi
{
    /**
     * GET /api/portes?humeur=1 (F03, RG05)
     * Les portes publiées et, si l'humeur est donnée, la porte conseillée (mise en avant, sans bloquer les autres).
     */
    public static function portes(): array
    {
        $humeur = self::humeurDemandee();

        return [
            'portes'              => (new PorteRepository())->publiees(),
            'humeur'              => $humeur,
            'porte_conseillee_id' => $humeur?->getPorteConseilleeId(),
        ];
    }

    /**
     * GET /api/portes/{slug}/bacs?humeur=1&temps=rapide (F05, RG04, RG05)
     * Les 5 bacs de la pièce. Dans chaque bac, les disques de l'humeur choisie passent en premier (RG04).
     * En visite rapide, 3 disques de la pièce sont conseillés et passent en tête (RG05).
     */
    public static function bacs(array $p): array
    {
        $porte = (new PorteRepository())->trouverParSlug($p['slug']);
        if ($porte === null || !$porte->estPubliee()) {
            throw new ErreurApi('Cette porte n\'existe pas.', 404);
        }

        $humeur = self::humeurDemandee();
        $temps  = self::tempsDemande();

        $albums    = (new AlbumRepository())->publiesParPorte($porte->getId());
        $conseille = $temps === 'rapide' ? self::troisConseilles($albums, $humeur) : [];

        // Chaque disque rejoint le bac de son artiste
        $parArtiste = [];
        foreach ($albums as $album) {
            $parArtiste[$album->getArtisteId()][] = $album;
        }

        $bacs = [];
        foreach ((new ArtisteRepository())->parPorte($porte->getId()) as $artiste) {
            $disques = $parArtiste[$artiste->getId()] ?? [];
            usort($disques, fn(Album $a, Album $b) => self::rang($a, $humeur, $conseille) <=> self::rang($b, $humeur, $conseille));

            $bacs[] = [
                'numero_bac' => $artiste->getNumeroBac(),
                'artiste'    => ['id' => $artiste->getId(), 'nom' => $artiste->getNom()],
                'albums'     => array_map(fn(Album $album) => $album->versTableau('ecoute') + [
                    'conseille'      => in_array($album->getId(), $conseille, true),
                    'humeur_choisie' => $humeur !== null && $album->getHumeur()->getId() === $humeur->getId(),
                ], $disques),
            ];
        }

        return [
            'porte'     => $porte,
            'humeur'    => $humeur,
            'temps'     => $temps,
            'conseilles' => $conseille,
            'bacs'      => $bacs,
        ];
    }

    /**
     * GET /api/albums/{id}?mode=ecoute|curieux (F06, RG06)
     * En mode Écoute : pochette, lecteur et titre. En mode Curieux : avec l'histoire de l'artiste et du disque.
     * Avec les avis et souvenirs validés (CF4) et, pour un membre, sa note et ses titres likés.
     */
    public static function album(array $p): array
    {
        $album = (new AlbumRepository())->trouverPublie((int) $p['id']);
        if ($album === null) {
            throw new ErreurApi('Ce disque n\'existe pas.', 404);
        }

        $artiste = (new ArtisteRepository())->trouverParId($album->getArtisteId());
        $album->setArtiste($artiste);
        $porte = (new PorteRepository())->trouverParId($artiste->getPorteId());

        $mode = ($_GET['mode'] ?? 'curieux') === 'ecoute' ? 'ecoute' : 'curieux';

        // Pour un membre connecté : sa note et ses titres likés (null pour un visiteur)
        $membre = Auth::utilisateur();
        $maNote = $membre !== null ? (new NoteRepository())->trouver((int) $membre['id'], $album->getId()) : null;

        return [
            'mode'          => $mode,
            'album'         => $album->versTableau($mode),
            'porte'         => ['id' => $porte->getId(), 'nom' => $porte->getNom(), 'slug' => $porte->getSlug(), 'couleur' => $porte->getCouleur()],
            'contributions' => (new ContributionRepository())->valideesParAlbum($album->getId()), // CF4 : seulement les validées
            'ma_note'       => $maNote?->getValeur(),
            'pistes_likees' => $membre !== null ? (new PisteRepository())->likeesParMembre((int) $membre['id'], $album->getId()) : null,
        ];
    }

    // -----------------------------------------------------------------

    /** Lit ?humeur= (1 à 4) ; null si absent, 422 s'il ne correspond à aucune humeur. */
    private static function humeurDemandee(): ?Humeur
    {
        if (!isset($_GET['humeur']) || $_GET['humeur'] === '') {
            return null;
        }
        $humeur = (new HumeurRepository())->trouverParId((int) $_GET['humeur']);
        if ($humeur === null) {
            throw new ErreurApi('Cette humeur n\'existe pas.', 422);
        }
        return $humeur;
    }

    /** Lit ?temps= : « rapide » ou « flanerie » (par défaut). */
    private static function tempsDemande(): string
    {
        $temps = $_GET['temps'] ?? 'flanerie';
        if (!in_array($temps, ['rapide', 'flanerie'], true)) {
            throw new ErreurApi('Le temps doit être « rapide » ou « flanerie ».', 422);
        }
        return $temps;
    }

    /**
     * RG05 : les 3 disques conseillés de la pièce. D'abord ceux de l'humeur choisie,
     * puis les mieux notés, puis les plus récents.
     * @param Album[] $albums
     * @return int[]
     */
    private static function troisConseilles(array $albums, ?Humeur $humeur): array
    {
        usort($albums, function (Album $a, Album $b) use ($humeur): int {
            $humeurA = $humeur !== null && $a->getHumeur()->getId() === $humeur->getId();
            $humeurB = $humeur !== null && $b->getHumeur()->getId() === $humeur->getId();
            return [$humeurB, $b->getNoteMoyenne() ?? 0, $b->getAnnee() ?? 0]
               <=> [$humeurA, $a->getNoteMoyenne() ?? 0, $a->getAnnee() ?? 0];
        });
        return array_map(fn(Album $album) => $album->getId(), array_slice($albums, 0, 3));
    }

    /** Ordre dans un bac : conseillé, puis humeur choisie (RG04), puis l'ordre du catalogue. */
    private static function rang(Album $album, ?Humeur $humeur, array $conseille): array
    {
        return [
            in_array($album->getId(), $conseille, true) ? 0 : 1,
            $humeur !== null && $album->getHumeur()->getId() === $humeur->getId() ? 0 : 1,
            $album->getId(),
        ];
    }
}