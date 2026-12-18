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

    // Spotify (bonus B08) : clés de l'application créée sur developer.spotify.com/dashboard
    // Vides = l'option Spotify est simplement masquée, le reste du site marche normalement.
    // Spotify refuse « localhost » : en local, ouvrir le site sur http://127.0.0.1:8000
    // En ligne : 'https://<site>.alwaysdata.net/spotify/retour' (à ajouter aussi dans le Dashboard Spotify)
    'spotify_client_id'     => '',
    'spotify_client_secret' => '',
    'spotify_redirect_uri'  => 'http://127.0.0.1:8000/spotify/retour',

    // XAMPP sous Windows, seulement si Spotify répond « Impossible de joindre Spotify » :
    // 'curl_cainfo' => 'C:/xampp/apache/bin/curl-ca-bundle.crt',
    'curl_cainfo' => '',
];