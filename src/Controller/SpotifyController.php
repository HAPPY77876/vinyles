<?php
declare(strict_types=1);

namespace App\Controller;

use App\Core\ErreurApi;
use App\Core\SpotifyClient;

/**
 * Les deux pages de la connexion Spotify (B08), ouvertes dans une petite fenêtre (spotify.js) :
 *   /spotify/connexion : envoie le visiteur vers la page de connexion de Spotify
 *   /spotify/retour    : Spotify y revient ; la petite fenêtre prévient la page du magasin et se ferme
 */
final class SpotifyController
{
    public static function connexion(): void
    {
        $spotify = new SpotifyClient();
        if (!$spotify->estConfigure()) {
            self::page('L\'option Spotify n\'est pas disponible pour le moment.', false);
            return;
        }

        // Spotify n'accepte que 127.0.0.1 en local (pas « localhost ») : la session doit être sur la même adresse
        $hoteAttendu = parse_url($spotify->getRedirection(), PHP_URL_HOST) . (($port = parse_url($spotify->getRedirection(), PHP_URL_PORT)) ? ':' . $port : '');
        if (($_SERVER['HTTP_HOST'] ?? '') !== $hoteAttendu) {
            self::page('Pour te connecter à Spotify, ouvre le magasin à l\'adresse http://' . $hoteAttendu . '.', false);
            return;
        }

        header('Location: ' . $spotify->adresseConnexion());
    }

    public static function retour(): void
    {
        // Le visiteur a cliqué sur « Annuler » chez Spotify : il continue sa visite sans rien perdre
        if (isset($_GET['error'])) {
            self::page('Pas de souci, tu continues avec les extraits.', false);
            return;
        }
        try {
            (new SpotifyClient())->terminerConnexion((string) ($_GET['code'] ?? ''), (string) ($_GET['state'] ?? ''));
            self::page('Ton compte Spotify est connecté.', true);
        } catch (ErreurApi $erreur) {
            self::page($erreur->getMessage(), false);
        }
    }

    /** Petite page affichée dans la fenêtre : prévient la page du magasin, puis se ferme. */
    private static function page(string $message, bool $connecte): void
    {
        $message = htmlspecialchars($message, ENT_QUOTES);
        $etat    = $connecte ? 'connecte' : 'refuse';
        echo <<<HTML
        <!DOCTYPE html>
        <html lang="fr">
        <head><meta charset="utf-8"><title>Spotify · Vinyland</title></head>
        <body style="font-family: sans-serif; text-align: center; padding: 2rem;">
          <p>{$message}</p>
          <p><a href="/">Retour au magasin</a></p>
          <script>
            // La page du magasin se recharge pour afficher « Ajouter à ma playlist » (spotify.js)
            if (window.opener) {
              if ('{$etat}' === 'connecte') { window.opener.location.reload(); }
              setTimeout(() => window.close(), 1500);
            }
          </script>
        </body>
        </html>
        HTML;
    }
}
