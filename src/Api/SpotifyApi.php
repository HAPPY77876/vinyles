<?php
declare(strict_types=1);

namespace App\Api;

use App\Core\ErreurApi;
use App\Core\Router;
use App\Core\SpotifyClient;
use App\Repository\PisteRepository;

/**
 * Routes de l'option Spotify (B08). Ouvertes aux visiteurs, avec ou sans compte Vinyland :
 * le visiteur peut refuser et continuer sa visite sans rien perdre.
 */
final class SpotifyApi
{
    /** GET /api/spotify : l'option est-elle disponible, et le visiteur est-il connecté à Spotify ? */
    public static function etat(): array
    {
        return [
            'disponible' => (new SpotifyClient())->estConfigure(),
            'connecte'   => SpotifyClient::estConnecte(),
        ];
    }

    /** POST /api/spotify/playlist  { piste_id } : ajoute le titre à la playlist privée « Vinyland ». */
    public static function ajouterPlaylist(): array
    {
        $spotify = new SpotifyClient();
        if (!$spotify->estConfigure()) {
            throw new ErreurApi('L\'option Spotify n\'est pas disponible pour le moment.', 503);
        }

        $piste = (new PisteRepository())->trouverPubliee((int) (Router::corps()['piste_id'] ?? 0));
        if ($piste === null || $piste->getSpotifyId() === null) {
            throw new ErreurApi('Ce titre n\'existe pas sur Spotify.', 404);
        }

        $ajoute = $spotify->ajouterALaPlaylist($piste->getSpotifyId());
        return [
            'ajoute'   => $ajoute,
            'playlist' => SpotifyClient::NOM_PLAYLIST,
            'message'  => $ajoute ? 'Ajouté à ta playlist ' . SpotifyClient::NOM_PLAYLIST : 'Ce titre est déjà dans ta playlist',
        ];
    }

    /** POST /api/spotify/deconnexion : oublie les jetons Spotify de la session. */
    public static function deconnexion(): array
    {
        SpotifyClient::deconnecter();
        return ['ok' => true];
    }
}

