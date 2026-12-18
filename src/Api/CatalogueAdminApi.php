<?php
declare(strict_types=1);

namespace App\Api;

use App\Core\Auth;
use App\Core\ErreurApi;
use App\Core\Router;
use App\Model\Album;
use App\Model\Artiste;
use App\Model\Porte;
use App\Repository\AlbumRepository;
use App\Repository\ArtisteRepository;
use App\Repository\CatalogueAdminRepository;

/**
 * Back-office, gestion du catalogue (A3) : portes, artistes, albums et pistes.
 * Chaque route vérifie d'abord le rôle admin (RG17 : 401 ou 403 sinon).
 *
 *   GET    /api/admin/{ressource}          liste (filtres : ?porte_id=, ?artiste_id=, ?album_id=)
 *   GET    /api/admin/{ressource}/{id}     un élément
 *   POST   /api/admin/{ressource}          ajouter
 *   PUT    /api/admin/{ressource}/{id}     modifier (seulement les champs envoyés)
 *   DELETE /api/admin/{ressource}/{id}     supprimer (RG16)
 *   PATCH  /api/admin/albums/{id}/publication  { publie: true|false } (RG15)
 */
final class CatalogueAdminApi
{
    /**
     * Liste blanche : pour chaque ressource, sa table, son tri, ses filtres et ses champs modifiables.
     * Types : texte (longueur max), entier (min, max), booleen, couleur, slug, url, ref (table liée).
     */
    private const RESSOURCES = [
        'portes' => [
            'table' => 'porte', 'tri' => 'ordre, id', 'filtres' => [],
            'champs' => [
                'nom'              => ['type' => 'texte', 'max' => 50, 'requis' => true],
                'slug'             => ['type' => 'slug', 'max' => 50, 'requis' => true],
                'description'      => ['type' => 'texte', 'max' => 2000],
                'couleur'          => ['type' => 'couleur', 'requis' => true],
                'image_decor'      => ['type' => 'texte', 'max' => 255],
                'ordre'            => ['type' => 'entier', 'min' => 0, 'max' => 255],
                'publiee'          => ['type' => 'booleen'],
                'porte_voisine_id' => ['type' => 'ref', 'table' => 'porte'],
            ],
        ],
        'artistes' => [
            'table' => 'artiste', 'tri' => 'porte_id, numero_bac', 'filtres' => ['porte_id'],
            'champs' => [
                'porte_id'   => ['type' => 'ref', 'table' => 'porte', 'requis' => true],
                'nom'        => ['type' => 'texte', 'max' => 100, 'requis' => true],
                'biographie' => ['type' => 'texte', 'max' => 5000],
                'numero_bac' => ['type' => 'entier', 'min' => 1, 'max' => 5, 'requis' => true], // RG02
                'source'     => ['type' => 'texte', 'max' => 255], // CF1 : ex. « Wikipédia – Future Nostalgia »
            ],
        ],
        'albums' => [
            'table' => 'album', 'tri' => 'artiste_id, id', 'filtres' => ['artiste_id'],
            'champs' => [
                'artiste_id'   => ['type' => 'ref', 'table' => 'artiste', 'requis' => true], // RG03
                'titre'        => ['type' => 'texte', 'max' => 150, 'requis' => true],
                'annee'        => ['type' => 'entier', 'min' => 1900, 'max' => 2100, 'requis' => true],
                'pochette_url' => ['type' => 'url', 'max' => 255],
                'histoire'     => ['type' => 'texte', 'max' => 5000],
                'spotify_id'   => ['type' => 'texte', 'max' => 30],
                'humeur_id'    => ['type' => 'ref', 'table' => 'humeur', 'requis' => true], // RG04
            ],
        ],
        'pistes' => [
            'table' => 'piste', 'tri' => 'album_id, numero', 'filtres' => ['album_id'],
            'champs' => [
                'album_id'   => ['type' => 'ref', 'table' => 'album', 'requis' => true],
                'numero'     => ['type' => 'entier', 'min' => 1, 'max' => 99],
                'titre'      => ['type' => 'texte', 'max' => 150, 'requis' => true],
                'duree_s'    => ['type' => 'entier', 'min' => 1, 'max' => 3600],
                'spotify_id' => ['type' => 'texte', 'max' => 30],
            ],
        ],
    ];

    /** GET /api/admin/{ressource} */
    public static function lister(string $ressource): array
    {
        Auth::exigerRole('admin');
        $config = self::RESSOURCES[$ressource];

        if ($ressource === 'albums') {
            $artiste = isset($_GET['artiste_id']) ? (int) $_GET['artiste_id'] : null;
            return ['albums' => array_map([self::class, 'albumAdmin'], (new AlbumRepository())->tous($artiste))];
        }

        $filtres = [];
        foreach ($config['filtres'] as $filtre) {
            if (isset($_GET[$filtre]) && $_GET[$filtre] !== '') {
                $filtres[$filtre] = (int) $_GET[$filtre];
            }
        }
        return [$ressource => (new CatalogueAdminRepository())->lister($config['table'], $filtres, $config['tri'])];
    }

    /** GET /api/admin/{ressource}/{id} */
    public static function voir(string $ressource, array $p): array
    {
        Auth::exigerRole('admin');
        if ($ressource === 'albums') {
            return ['album' => self::albumAdmin(self::albumExistant((int) $p['id']))];
        }
        return [self::singulier($ressource) => self::existant($ressource, (int) $p['id'])];
    }

    /** POST /api/admin/{ressource} */
    public static function ajouter(string $ressource): array
    {
        Auth::exigerRole('admin');
        $config  = self::RESSOURCES[$ressource];
        $valeurs = self::valider($ressource, Router::corps(), true);
        self::verifierRegles($ressource, null, $valeurs);

        $id = (new CatalogueAdminRepository())->creer($config['table'], $valeurs);
        return self::voir($ressource, ['id' => $id]);
    }

    /** PUT /api/admin/{ressource}/{id} */
    public static function modifier(string $ressource, array $p): array
    {
        Auth::exigerRole('admin');
        $config  = self::RESSOURCES[$ressource];
        $id      = (int) $p['id'];
        $actuel  = self::existant($ressource, $id);
        $valeurs = self::valider($ressource, Router::corps(), false);
        self::verifierRegles($ressource, $id, $valeurs + $actuel);

        (new CatalogueAdminRepository())->modifier($config['table'], $id, $valeurs);
        self::garderPubliable($ressource, $valeurs + $actuel);
        return self::voir($ressource, ['id' => $id]);
    }

    /** DELETE /api/admin/{ressource}/{id} (RG16) */
    public static function supprimer(string $ressource, array $p): array
    {
        Auth::exigerRole('admin');
        $config = self::RESSOURCES[$ressource];
        $id     = (int) $p['id'];
        $ligne  = self::existant($ressource, $id);
        $base   = new CatalogueAdminRepository();

        // RG16 avec les classes métier : une porte sans artiste, un artiste sans album
        if ($ressource === 'portes') {
            $porte = Porte::depuisLigne($ligne);
            $porte->setArtistes((new ArtisteRepository())->parPorte($id));
            if (!$porte->estSupprimable()) {
                throw new ErreurApi('Cette porte contient encore des artistes : supprime-les d\'abord (RG16).', 409);
            }
        }
        if ($ressource === 'artistes') {
            $artiste = Artiste::depuisLigne($ligne);
            $artiste->setAlbums((new AlbumRepository())->tous($id));
            if (!$artiste->estSupprimable()) {
                throw new ErreurApi('Cet artiste a encore des albums : supprime-les d\'abord (RG16).', 409);
            }
        }
        // RG03, RG15 : un album publié garde au moins une piste
        if ($ressource === 'pistes') {
            $album = self::albumExistant((int) $ligne['album_id']);
            if ($album->estPublie() && count($album->getPistes()) <= 1) {
                throw new ErreurApi('C\'est la dernière piste d\'un album publié : dépublie l\'album d\'abord (RG03).', 409);
            }
        }

        $base->supprimer($config['table'], $id);
        return ['ok' => true];
    }

    /** PATCH /api/admin/albums/{id}/publication  { publie: true|false } (RG15) */
    public static function publication(array $p): array
    {
        Auth::exigerRole('admin');
        $album  = self::albumExistant((int) $p['id']);
        $publie = filter_var(Router::corps()['publie'] ?? true, FILTER_VALIDATE_BOOLEAN);

        if ($publie) {
            $album->publier(); // 422 s'il manque la pochette, une piste ou le lien Spotify
        }
        (new CatalogueAdminRepository())->changerPublication($album->getId(), $publie);
        return ['album' => self::albumAdmin(self::albumExistant($album->getId()))];
    }

    // -----------------------------------------------------------------

    /** Garde seulement les champs connus et vérifie chacun ; en ajout, les champs requis doivent être là. */
    private static function valider(string $ressource, array $donnees, bool $ajout): array
    {
        $valeurs = [];
        $base = new CatalogueAdminRepository();

        foreach (self::RESSOURCES[$ressource]['champs'] as $champ => $regle) {
            if (!array_key_exists($champ, $donnees)) {
                if ($ajout && !empty($regle['requis'])) {
                    throw new ErreurApi("Le champ « $champ » est obligatoire.", 422);
                }
                continue;
            }
            $valeur = $donnees[$champ];
            if (is_string($valeur)) {
                $valeur = trim($valeur);
            }
            if ($valeur === '' || $valeur === null) {
                if (!empty($regle['requis'])) {
                    throw new ErreurApi("Le champ « $champ » est obligatoire.", 422);
                }
                $valeurs[$champ] = null;
                continue;
            }

            $valeurs[$champ] = match ($regle['type']) {
                'texte'   => self::texte($champ, $valeur, $regle['max']),
                'slug'    => preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/', (string) $valeur) === 1 && strlen((string) $valeur) <= $regle['max']
                    ? (string) $valeur
                    : throw new ErreurApi('Le slug ne contient que des minuscules, des chiffres et des tirets (ex. hip-hop).', 422),
                'couleur' => preg_match('/^#[0-9A-Fa-f]{6}$/', (string) $valeur) === 1
                    ? strtoupper((string) $valeur)
                    : throw new ErreurApi('La couleur s\'écrit #RRGGBB (ex. #EB1F72).', 422),
                'url'     => filter_var($valeur, FILTER_VALIDATE_URL) !== false && str_starts_with((string) $valeur, 'https://')
                    ? self::texte($champ, $valeur, $regle['max'])
                    : throw new ErreurApi("Le champ « $champ » doit être une adresse https://.", 422),
                'entier'  => self::entier($champ, $valeur, $regle['min'], $regle['max']),
                'booleen' => (int) filter_var($valeur, FILTER_VALIDATE_BOOLEAN),
                'ref'     => $base->trouver($regle['table'], (int) $valeur) !== null
                    ? (int) $valeur
                    : throw new ErreurApi("« $champ » ne correspond à aucun élément.", 422),
            };
        }
        if ($valeurs === []) {
            throw new ErreurApi('Aucun champ à enregistrer.', 422);
        }
        return $valeurs;
    }

    /** Règles qui dépendent de plusieurs champs, vérifiées par les classes métier. */
    private static function verifierRegles(string $ressource, ?int $id, array $ligne): void
    {
        if ($ressource === 'portes' && $id !== null) {
            // RG09 : le constructeur de Porte refuse une porte voisine d'elle-même (422)
            Porte::depuisLigne(['id' => $id] + $ligne);
        }
    }

    /** RG15 : un album publié qu'on modifie doit rester complet ; sinon il est dépublié. */
    private static function garderPubliable(string $ressource, array $ligne): void
    {
        if ($ressource !== 'albums' || empty($ligne['publie'])) {
            return;
        }
        $album = self::albumExistant((int) $ligne['id']);
        if (!$album->estPubliable()) {
            (new CatalogueAdminRepository())->changerPublication($album->getId(), false);
        }
    }

    private static function texte(string $champ, mixed $valeur, int $max): string
    {
        $texte = (string) $valeur;
        if (mb_strlen($texte) > $max) {
            throw new ErreurApi("Le champ « $champ » fait au plus $max caractères.", 422);
        }
        return $texte;
    }

    private static function entier(string $champ, mixed $valeur, int $min, int $max): int
    {
        $nombre = filter_var($valeur, FILTER_VALIDATE_INT);
        if ($nombre === false || $nombre < $min || $nombre > $max) {
            throw new ErreurApi("Le champ « $champ » va de $min à $max.", 422);
        }
        return $nombre;
    }

    private static function existant(string $ressource, int $id): array
    {
        $ligne = (new CatalogueAdminRepository())->trouver(self::RESSOURCES[$ressource]['table'], $id);
        if ($ligne === null) {
            throw new ErreurApi('Élément introuvable.', 404);
        }
        return $ligne;
    }

    private static function albumExistant(int $id): Album
    {
        $album = (new AlbumRepository())->trouver($id);
        if ($album === null) {
            throw new ErreurApi('Album introuvable.', 404);
        }
        return $album;
    }

    /** Un album pour le back-office : tout son contenu, s'il est publié et s'il peut l'être (A3). */
    private static function albumAdmin(Album $album): array
    {
        return $album->versTableau('curieux') + [
            'spotify_id' => $album->getSpotifyId(),
            'humeur_id'  => $album->getHumeur()->getId(),
            'publie'     => $album->estPublie(),
            'publiable'  => $album->estPubliable(), // A3 : « Publier » reste désactivé sinon
        ];
    }

    private static function singulier(string $ressource): string
    {
        return ['portes' => 'porte', 'artistes' => 'artiste', 'albums' => 'album', 'pistes' => 'piste'][$ressource];
    }

}