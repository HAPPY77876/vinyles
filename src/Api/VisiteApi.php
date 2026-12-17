<?php
declare(strict_types=1);

namespace App\Api;

use App\Core\ErreurApi;
use App\Core\Router;
use App\Model\Evenement;
use App\Model\Porte;
use App\Model\TypeEvenement;
use App\Model\Visite;
use App\Repository\AlbumRepository;
use App\Repository\HumeurRepository;
use App\Repository\PorteRepository;
use App\Repository\VisiteRepository;

/**
 * Routes publiques de la visite (cahier technique, 6.5) : démarrer, noter le parcours, récap de la caisse.
 * Une visite est anonyme (CF5) : seul le navigateur connaît son jeton.
 */
final class VisiteApi
{
    /**
     * POST /api/visites  { mode, humeur_id, temps } (F02, F12, RG18)
     * Démarre une visite après le comptoir. Le navigateur garde le jeton pour la suite.
     */
    public static function demarrer(): array
    {
        $d = Router::corps();

        $humeur = (new HumeurRepository())->trouverParId((int) ($d['humeur_id'] ?? 0));
        if ($humeur === null) {
            throw new ErreurApi('Choisis une humeur.', 422);
        }

        // Visite vérifie le mode et le temps (422 sinon)
        $visite = new Visite(
            null,
            bin2hex(random_bytes(16)),
            (string) ($d['mode'] ?? ''),
            $humeur->getId(),
            (string) ($d['temps'] ?? ''),
            date('Y-m-d H:i:s'),
        );

        return ['visite' => (new VisiteRepository())->creer($visite)];
    }

    /**
     * POST /api/visites/{jeton}/evenements (RG18)
     * { type: 'entree_piece', porte_id } quand on entre dans une pièce,
     * { type: 'ecoute', album_id } quand on écoute un disque.
     */
    public static function evenement(array $p): array
    {
        $visites = new VisiteRepository();
        $visite  = self::visite($visites, $p['jeton']);
        $d       = Router::corps();

        $type = TypeEvenement::tryFrom((string) ($d['type'] ?? ''));
        if ($type === null) {
            throw new ErreurApi('Le type doit être « entree_piece » ou « ecoute ».', 422);
        }

        $porteId = isset($d['porte_id']) ? (int) $d['porte_id'] : null;
        $albumId = isset($d['album_id']) ? (int) $d['album_id'] : null;

        if ($porteId !== null) {
            $porte = (new PorteRepository())->trouverParId($porteId);
            if ($porte === null || !$porte->estPubliee()) {
                throw new ErreurApi('Cette porte n\'existe pas.', 404);
            }
        }
        if ($albumId !== null && (new AlbumRepository())->publiesParIds([$albumId]) === []) {
            throw new ErreurApi('Ce disque n\'existe pas.', 404);
        }

        // Evenement vérifie la cohérence : une entrée désigne une porte, une écoute un disque (422 sinon)
        $evenement = new Evenement(null, $visite->getId(), $type, $porteId, $albumId, date('Y-m-d H:i:s'));
        $visites->ajouterEvenement($evenement);

        return ['ok' => true];
    }

    /**
     * GET /api/visites/{jeton}/recap (F12)
     * Le ticket de la caisse : pièces visitées, titres écoutés, genre du jour, humeur
     * et un dernier conseil (un disque du genre du jour pas encore écouté).
     * Le premier passage à la caisse termine la visite.
     */
    public static function recap(array $p): array
    {
        $visites = new VisiteRepository();
        $visite  = self::visite($visites, $p['jeton']);
        $visites->terminer($visite->getId());

        $portes = new PorteRepository();
        $pieces = [];
        foreach ($visite->getPortesVisitees() as $porteId) {
            $porte = $portes->trouverParId($porteId);
            if ($porte !== null) {
                $pieces[] = self::porteCourte($porte);
            }
        }

        $genre   = $visite->getPorteDuJour() !== null ? $portes->trouverParId($visite->getPorteDuJour()) : null;
        $conseil = $genre !== null
            ? (new AlbumRepository())->auHasard([], [$genre->getId()], $visite->getAlbumsEcoutes())
            : null;

        return [
            'mode'           => $visite->getMode(),
            'temps'          => $visite->getTemps(),
            'humeur'         => (new HumeurRepository())->trouverParId($visite->getHumeurId()),
            'pieces'         => $pieces,
            'titres_ecoutes' => count($visite->getAlbumsEcoutes()),
            'genre_du_jour'  => $genre !== null ? self::porteCourte($genre) : null,
            'conseil'        => $conseil !== null
                ? $conseil->versTableau('ecoute') + ['lien' => '/musique?album=' . $conseil->getId()]
                : null,
        ];
    }

    // -----------------------------------------------------------------

    /** La visite du jeton (32 caractères hexadécimaux), 404 si elle n'existe pas. */
    private static function visite(VisiteRepository $visites, string $jeton): Visite
    {
        $visite = preg_match('/^[a-f0-9]{32}$/', $jeton) === 1 ? $visites->trouverParJeton($jeton) : null;
        if ($visite === null) {
            throw new ErreurApi('Cette visite n\'existe pas.', 404);
        }
        return $visite;
    }

    private static function porteCourte(Porte $porte): array
    {
        return ['id' => $porte->getId(), 'nom' => $porte->getNom(), 'slug' => $porte->getSlug(), 'couleur' => $porte->getCouleur()];
    }
}