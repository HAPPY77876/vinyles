<?php
declare(strict_types=1);

namespace App\Api;

use App\Core\Auth;
use App\Core\ErreurApi;
use App\Model\Album;
use App\Model\Porte;
use App\Repository\AlbumRepository;
use App\Repository\ArtisteRepository;
use App\Repository\BacRepository;
use App\Repository\PorteRepository;

/**
 * Routes publiques pour découvrir des disques (cahier technique, 6.5) :
 * vitrine, porte Surprise, recommandation et recherche.
 */
final class DecouverteApi
{
    /**
     * GET /api/vitrine (F01, RG19)
     * Les disques les mieux notés, à condition d'avoir au moins 3 notes.
     * Liste vide tant que personne n'a noté : la page affiche alors un message.
     */
    public static function vitrine(): array
    {
        $albums = (new AlbumRepository())->mieuxNotes();
        return ['albums' => array_map([self::class, 'carte'], $albums)];
    }

    /**
     * GET /api/surprise?depuis=pop (F04, RG08)
     * Un disque publié tiré au hasard, dans une autre porte que celle qu'on vient de visiter.
     */
    public static function surprise(): array
    {
        $exclues = [];
        $depuis = trim((string) ($_GET['depuis'] ?? ''));
        if ($depuis !== '') {
            $porte = (new PorteRepository())->trouverParSlug($depuis);
            if ($porte !== null) {
                $exclues[] = $porte->getId();
            }
        }

        $album = (new AlbumRepository())->auHasard($exclues);
        if ($album === null) {
            throw new ErreurApi('Aucun disque à proposer pour le moment.', 404);
        }
        return ['album' => self::carte($album), 'porte' => self::porteCourte(self::porteDe($album))];
    }

    /**
     * GET /api/recommandation?porte=pop&bac=4,7 (F11, RG09)
     * Si Mon bac n'est pas vide : un disque pas encore dans le bac, du même genre qu'un disque du bac.
     * Sinon : la porte voisine de la pièce qu'on quitte.
     * Le bac vient du compte si on est connecté, sinon du paramètre bac (bac gardé dans le navigateur, RG10).
     */
    public static function recommandation(): array
    {
        $portes = new PorteRepository();
        $slug = trim((string) ($_GET['porte'] ?? ''));
        $porteQuittee = null;
        if ($slug !== '') {
            $porteQuittee = $portes->trouverParSlug($slug);
            if ($porteQuittee === null || !$porteQuittee->estPubliee()) {
                throw new ErreurApi('Cette porte n\'existe pas.', 404);
            }
        }

        // 1. Un disque lié à Mon bac
        $albums = new AlbumRepository();
        $bac = $albums->publiesParIds(self::idsDuBac());
        if ($bac !== []) {
            $modele = $bac[array_rand($bac)];
            $genre  = $modele->getArtiste()->getPorteId();
            $idsBac = array_map(fn(Album $album) => $album->getId(), $bac);
            $album  = $albums->auHasard([], [$genre], $idsBac);
            if ($album !== null) {
                return [
                    'type'   => 'album',
                    'raison' => 'Tu as mis « ' . $modele->getTitre() . ' » dans ton bac : écoute aussi celui-ci.',
                    'album'  => self::carte($album),
                    'porte'  => self::porteCourte(self::porteDe($album)),
                ];
            }
        }

        // 2. Sinon, la porte voisine (ou une autre porte publiée)
        if ($porteQuittee === null) {
            throw new ErreurApi('Indique la porte que tu quittes (?porte=) ou des disques de ton bac (?bac=).', 422);
        }
        $voisine = $porteQuittee->getPorteVoisineId() !== null ? $portes->trouverParId($porteQuittee->getPorteVoisineId()) : null;
        if ($voisine === null || !$voisine->estPubliee()) {
            $autres  = array_values(array_filter($portes->publiees(), fn(Porte $p) => $p->getId() !== $porteQuittee->getId()));
            $voisine = $autres[0] ?? null;
        }
        if ($voisine === null) {
            throw new ErreurApi('Aucune autre porte à conseiller pour le moment.', 404);
        }
        return [
            'type'   => 'porte',
            'raison' => 'Tu as aimé ' . $porteQuittee->getNom() . ' ? Pousse la porte ' . $voisine->getNom() . '.',
            'porte'  => self::porteCourte($voisine) + ['lien' => '/piece?porte=' . rawurlencode($voisine->getSlug())],
        ];
    }

    /**
     * GET /api/recherche?q=daft (F14)
     * Genres, artistes et disques dont le nom contient le texte (2 caractères minimum).
     * Chaque résultat : { type: genre|artiste|album, nom, detail, lien }.
     */
    public static function recherche(): array
    {
        $texte = trim((string) ($_GET['q'] ?? ''));
        if (mb_strlen($texte) < 2) {
            return ['resultats' => []];
        }
        $texte = mb_substr($texte, 0, 50);

        $portes = new PorteRepository();
        $slugs = [];
        $noms  = [];
        foreach ($portes->publiees() as $porte) {
            $slugs[$porte->getId()] = $porte->getSlug();
            $noms[$porte->getId()]  = $porte->getNom();
        }

        $resultats = [];
        foreach ($portes->rechercher($texte) as $porte) {
            $resultats[] = [
                'type'   => 'genre',
                'nom'    => $porte->getNom(),
                'detail' => 'Porte du hall',
                'lien'   => '/piece?porte=' . rawurlencode($porte->getSlug()),
            ];
        }
        foreach ((new ArtisteRepository())->rechercher($texte) as $artiste) {
            $resultats[] = [
                'type'   => 'artiste',
                'nom'    => $artiste->getNom(),
                'detail' => $noms[$artiste->getPorteId()] . ' · bac ' . $artiste->getNumeroBac(),
                'lien'   => '/piece?porte=' . rawurlencode($slugs[$artiste->getPorteId()]) . '#bac-' . $artiste->getNumeroBac(),
            ];
        }
        foreach ((new AlbumRepository())->rechercher($texte) as $album) {
            $resultats[] = [
                'type'   => 'album',
                'nom'    => $album->getTitre(),
                'detail' => $album->getArtiste()->getNom() . ($album->getAnnee() !== null ? ' · ' . $album->getAnnee() : ''),
                'lien'   => '/musique?album=' . $album->getId(),
            ];
        }
        return ['resultats' => $resultats];
    }

    // -----------------------------------------------------------------

    /** Un disque pour une vignette : version Écoute (RG06), avec le lien vers sa fiche. */
    private static function carte(Album $album): array
    {
        return $album->versTableau('ecoute') + ['lien' => '/musique?album=' . $album->getId()];
    }

    private static function porteDe(Album $album): Porte
    {
        return (new PorteRepository())->trouverParId($album->getArtiste()->getPorteId());
    }

    private static function porteCourte(Porte $porte): array
    {
        return ['id' => $porte->getId(), 'nom' => $porte->getNom(), 'slug' => $porte->getSlug(), 'couleur' => $porte->getCouleur()];
    }

    /** @return int[] le bac du compte si on est connecté, sinon ?bac=4,7 (bac gardé dans le navigateur) */
    private static function idsDuBac(): array
    {
        $utilisateur = Auth::utilisateur();
        if ($utilisateur !== null) {
            return (new BacRepository())->idsAlbums((int) $utilisateur['id']);
        }
        $bac = trim((string) ($_GET['bac'] ?? ''));
        return $bac === '' ? [] : array_slice(array_map('intval', explode(',', $bac)), 0, 50);
    }
}