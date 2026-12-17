<?php
/**
 * Modèle des réglages du site.
 * Copier ce fichier en config.php et y mettre les vrais accès.
 * config.php n'est pas versionné (.gitignore) : ne jamais y commiter de mot de passe.
 */
return [
    // Base de données
    'db_host' => 'localhost',
    'db_port' => 3306,
    'db_name' => 'vinyles',
    'db_user' => 'root',
    'db_pass' => '',

    // Spotify (bonus B08), à remplir plus tard
    'spotify_client_id'     => '',
    'spotify_client_secret' => '',
    'spotify_redirect_uri'  => 'http://localhost:8000/spotify/retour',
];