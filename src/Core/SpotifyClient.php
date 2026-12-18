<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Option Spotify (B08) : connexion du visiteur à son compte Spotify et ajout de titres à sa playlist.
 *
 * - Connexion OAuth « Authorization Code » : le secret reste sur le serveur (config.php), jamais dans le JS.
 * - Les jetons Spotify restent dans la session PHP du visiteur : rien n'est enregistré en base (CF5),
 *   et tout disparaît à la déconnexion ou à la fermeture du navigateur.
 * - Seul droit demandé : modifier une playlist privée (playlist-modify-private).
 */
final class SpotifyClient
{
    private const AUTORISATION = 'https://accounts.spotify.com/authorize';
    private const JETON        = 'https://accounts.spotify.com/api/token';
    private const API          = 'https://api.spotify.com/v1';
    private const DROITS       = 'playlist-modify-private playlist-read-private';
    public const NOM_PLAYLIST  = 'Vinyland';

    private array $config;

    public function __construct()
    {
        $dossier = dirname(__DIR__, 2) . '/config/';
        $this->config = require (is_file($dossier . 'config.php') ? $dossier . 'config.php' : $dossier . 'config.example.php');
    }

    /** Les clés Spotify sont-elles remplies dans config.php ? */
    public function estConfigure(): bool
    {
        return ($this->config['spotify_client_id'] ?? '') !== ''
            && ($this->config['spotify_client_secret'] ?? '') !== ''
            && ($this->config['spotify_redirect_uri'] ?? '') !== '';
    }

    public static function estConnecte(): bool
    {
        Session::demarrer();
        return isset($_SESSION['spotify']['acces']);
    }

    public function getRedirection(): string
    {
        return $this->config['spotify_redirect_uri'];
    }

    /** Adresse de la page de connexion Spotify. Le « state » protège le retour contre la falsification (CSRF). */
    public function adresseConnexion(): string
    {
        Session::demarrer();
        $_SESSION['spotify_state'] = bin2hex(random_bytes(16));

        return self::AUTORISATION . '?' . http_build_query([
            'response_type' => 'code',
            'client_id'     => $this->config['spotify_client_id'],
            'scope'         => self::DROITS,
            'redirect_uri'  => $this->config['spotify_redirect_uri'],
            'state'         => $_SESSION['spotify_state'],
        ]);
    }

    /** Retour de Spotify : vérifie le state, échange le code contre les jetons et les garde en session. */
    public function terminerConnexion(string $code, string $state): void
    {
        Session::demarrer();
        $attendu = $_SESSION['spotify_state'] ?? '';
        unset($_SESSION['spotify_state']);
        if ($attendu === '' || !hash_equals($attendu, $state)) {
            throw new ErreurApi('La connexion à Spotify a expiré, recommence.', 400);
        }

        $reponse = $this->demanderJeton(['grant_type' => 'authorization_code', 'code' => $code, 'redirect_uri' => $this->getRedirection()]);
        $this->garderJetons($reponse);
    }

    public static function deconnecter(): void
    {
        Session::demarrer();
        unset($_SESSION['spotify'], $_SESSION['spotify_state']);
    }

    /**
     * Ajoute un titre à la playlist « Vinyland » du visiteur (créée la première fois).
     * @return bool false si le titre y était déjà (ajouté pendant cette session)
     */
    public function ajouterALaPlaylist(string $spotifyIdTitre): bool
    {
        Session::demarrer();
        $deja = $_SESSION['spotify']['ajoutes'] ?? [];
        if (in_array($spotifyIdTitre, $deja, true)) {
            return false;
        }

        $playlist = $this->playlistVinyland();
        $this->appeler('POST', '/playlists/' . rawurlencode($playlist) . '/items', ['uris' => ['spotify:track:' . $spotifyIdTitre]]);

        $_SESSION['spotify']['ajoutes'][] = $spotifyIdTitre;
        return true;
    }

    // -----------------------------------------------------------------

    /** L'id de la playlist « Vinyland » : gardée en session, sinon retrouvée, sinon créée (privée). */
    private function playlistVinyland(): string
    {
        if (isset($_SESSION['spotify']['playlist'])) {
            return $_SESSION['spotify']['playlist'];
        }

        // Retrouve une playlist Vinyland déjà créée lors d'une visite précédente
        $mesPlaylists = $this->appeler('GET', '/me/playlists?limit=50');
        foreach ($mesPlaylists['items'] ?? [] as $playlist) {
            if (($playlist['name'] ?? '') === self::NOM_PLAYLIST) {
                return $_SESSION['spotify']['playlist'] = $playlist['id'];
            }
        }

        $nouvelle = $this->appeler('POST', '/me/playlists', [
            'name'        => self::NOM_PLAYLIST,
            'public'      => false,
            'description' => 'Les titres aimés pendant ma visite chez Vinyland',
        ]);
        return $_SESSION['spotify']['playlist'] = $nouvelle['id'];
    }

    /** Appel à l'API Spotify avec le jeton du visiteur ; le jeton est renouvelé s'il a expiré. */
    private function appeler(string $methode, string $chemin, ?array $corps = null): array
    {
        if (!self::estConnecte()) {
            throw new ErreurApi('Connecte-toi d\'abord à Spotify.', 401);
        }
        if (time() >= ($_SESSION['spotify']['expire'] ?? 0)) {
            $this->renouveler();
        }

        [$statut, $reponse] = $this->envoyer($methode, self::API . $chemin, [
            'Authorization: Bearer ' . $_SESSION['spotify']['acces'],
            'Content-Type: application/json',
        ], $corps !== null ? json_encode($corps) : null);

        if ($statut === 401) {
            self::deconnecter();
            throw new ErreurApi('Ta connexion Spotify a expiré, reconnecte-toi.', 401);
        }
        if ($statut === 403) {
            throw new ErreurApi('Spotify refuse cette action pour ce compte (compte non autorisé dans l\'application).', 403);
        }
        if ($statut === 429) {
            throw new ErreurApi('Spotify est très demandé, réessaie dans un instant.', 429);
        }
        if ($statut < 200 || $statut >= 300) {
            error_log("Spotify $methode $chemin : $statut " . substr($reponse, 0, 300));
            throw new ErreurApi('Spotify ne répond pas pour le moment, réessaie plus tard.', 502);
        }
        return json_decode($reponse, true) ?? [];
    }

    /** Le jeton d'accès dure 1 h : on en demande un nouveau avec le jeton de renouvellement. */
    private function renouveler(): void
    {
        $renouvellement = $_SESSION['spotify']['renouvellement'] ?? null;
        if ($renouvellement === null) {
            self::deconnecter();
            throw new ErreurApi('Ta connexion Spotify a expiré, reconnecte-toi.', 401);
        }
        try {
            $this->garderJetons($this->demanderJeton(['grant_type' => 'refresh_token', 'refresh_token' => $renouvellement]));
        } catch (ErreurApi $erreur) {
            self::deconnecter();
            throw new ErreurApi('Ta connexion Spotify a expiré, reconnecte-toi.', 401);
        }
    }

    private function demanderJeton(array $donnees): array
    {
        $identifiants = base64_encode($this->config['spotify_client_id'] . ':' . $this->config['spotify_client_secret']);
        [$statut, $reponse] = $this->envoyer('POST', self::JETON, [
            'Authorization: Basic ' . $identifiants,
            'Content-Type: application/x-www-form-urlencoded',
        ], http_build_query($donnees));

        $json = json_decode($reponse, true) ?? [];
        if ($statut !== 200 || !isset($json['access_token'])) {
            error_log('Spotify jeton : ' . $statut . ' ' . substr($reponse, 0, 300));
            throw new ErreurApi('La connexion à Spotify a échoué.', 502);
        }
        return $json;
    }

    private function garderJetons(array $jetons): void
    {
        $ancien = $_SESSION['spotify'] ?? [];
        $_SESSION['spotify'] = [
            'acces'          => $jetons['access_token'],
            // Spotify renvoie parfois un nouveau jeton de renouvellement : on garde le plus récent
            'renouvellement' => $jetons['refresh_token'] ?? ($ancien['renouvellement'] ?? null),
            'expire'         => time() + (int) ($jetons['expires_in'] ?? 3600) - 60,
            'playlist'       => $ancien['playlist'] ?? null,
            'ajoutes'        => $ancien['ajoutes'] ?? [],
        ];
        if ($_SESSION['spotify']['playlist'] === null) {
            unset($_SESSION['spotify']['playlist']);
        }
    }

    /** Requête HTTPS avec cURL. @return array{0: int, 1: string} code HTTP et corps de la réponse */
    private function envoyer(string $methode, string $adresse, array $entetes, ?string $corps): array
    {
        $requete = curl_init($adresse);
        curl_setopt_array($requete, [
            CURLOPT_CUSTOMREQUEST  => $methode,
            CURLOPT_HTTPHEADER     => $entetes,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 10,
        ]);
        if ($corps !== null) {
            curl_setopt($requete, CURLOPT_POSTFIELDS, $corps);
        }
        // XAMPP sous Windows : PHP ne connaît pas toujours les certificats HTTPS ; config.php peut indiquer le fichier
        if (($this->config['curl_cainfo'] ?? '') !== '') {
            curl_setopt($requete, CURLOPT_CAINFO, $this->config['curl_cainfo']);
        }
        $reponse = curl_exec($requete);
        $statut  = (int) curl_getinfo($requete, CURLINFO_RESPONSE_CODE);
        $erreur  = curl_error($requete);
        curl_close($requete);

        if ($reponse === false) {
            error_log('Spotify réseau : ' . $erreur);
            throw new ErreurApi('Impossible de joindre Spotify pour le moment.', 502);
        }
        return [$statut, (string) $reponse];
    }
}
