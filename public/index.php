<?php
declare(strict_types=1);

// Adresse demandée, sans ce qui suit le « ? »
$uri = strtok($_SERVER['REQUEST_URI'], '?');

// Serveur PHP intégré (en local) : laisse passer les vrais fichiers (CSS, JS, images, polices),
// uniquement s'ils sont dans public/
if (PHP_SAPI === 'cli-server') {
    $fichier = realpath(__DIR__ . $uri);
    if ($fichier !== false && str_starts_with($fichier, __DIR__) && is_file($fichier)) {
        return false;
    }
}

// Chargement automatique des classes, et session (jeton CSRF, connexion des membres)
require __DIR__ . '/../src/Core/Autoloader.php';
App\Core\Autoloader::enregistrer();
App\Core\Session::demarrer();

$chemin = trim($uri, '/');

// L'API (/api/...) : le Router envoie chaque adresse vers sa fonction et répond en JSON
if ($chemin === 'api' || str_starts_with($chemin, 'api/')) {
    // Les envois (POST, PUT, PATCH, DELETE) exigent le jeton CSRF
    if (!App\Core\Csrf::requeteAutorisee()) {
        App\Core\Router::envoyer(['erreur' => 'Jeton de sécurité manquant ou invalide'], 403);
        exit;
    }

    $router = new App\Core\Router();
    require __DIR__ . '/../src/Api/routes.php';
    $router->traiter($_SERVER['REQUEST_METHOD'], $uri);
    exit;
}

// Connexion Spotify (B08) : deux pages à part, ouvertes dans une petite fenêtre
if ($chemin === 'spotify/connexion') {
    App\Controller\SpotifyController::connexion();
    exit;
}
if ($chemin === 'spotify/retour') {
    App\Controller\SpotifyController::retour();
    exit;
}

// Back-office (A1, RG17) : réservé aux comptes admin, vérifié ici côté serveur à chaque page
if ($chemin === 'admin' || str_starts_with($chemin, 'admin/')) {
    $pagesAdmin = [
        'admin'            => ['vue' => 'tableau-de-bord', 'titre' => 'Tableau de bord'], // A2
        'admin/portes'     => ['vue' => 'portes',          'titre' => 'Portes'],          // A3
        'admin/artistes'   => ['vue' => 'artistes',        'titre' => 'Artistes'],        // A3
        'admin/albums'     => ['vue' => 'albums',          'titre' => 'Albums'],          // A3
        'admin/album'      => ['vue' => 'album',           'titre' => 'Album'],           // A3 : ajouter ou modifier
        'admin/moderation' => ['vue' => 'moderation',      'titre' => 'Avis à modérer'],  // A4
        'admin/visites'    => ['vue' => 'visites',         'titre' => 'Visites'],         // A5
    ];
    if ($chemin === 'admin/catalogue') {   // ancienne adresse
        header('Location: /admin/albums');
        exit;
    }
    $utilisateur = App\Core\Auth::utilisateur();

    if (!isset($pagesAdmin[$chemin])) {
        http_response_code(404);
        $vue = 'introuvable';
        $titre = 'Page introuvable';
    } elseif ($utilisateur === null) {
        $vue = 'connexion';            // pas connecté : formulaire de connexion
        $titre = 'Connexion';
    } elseif ($utilisateur['role'] !== 'admin') {
        http_response_code(403);       // connecté, mais pas admin
        $vue = 'interdit';
        $titre = 'Accès réservé';
    } else {
        $vue = $pagesAdmin[$chemin]['vue'];
        $titre = $pagesAdmin[$chemin]['titre'];
    }

    require __DIR__ . '/../templates/admin/gabarit.php';
    exit;
}

// Liste blanche des pages : seul ce qui est ici peut être affiché.
// Les scripts de la barre du haut et des fenêtres sont chargés partout par layout.php.
$pages = [
    'devanture'        => ['titre' => 'Bienvenue',              'scripts' => ['vitrine.js']],
    'comptoir'         => ['titre' => 'Le comptoir',            'scripts' => []],
    'hall'             => ['titre' => 'Le hall',                'scripts' => []],
    'piece'            => ['titre' => 'Les bacs',               'scripts' => ['bacs.js']],
    'musique'          => ['titre' => 'Fiche du disque',        'scripts' => ['contribution.js']],
    'mon-bac'          => ['titre' => 'Mon bac',                'scripts' => []],
    'caisse'           => ['titre' => 'La caisse',              'scripts' => ['caisse.js']],
    'compte'           => ['titre' => 'Mon compte',             'scripts' => []],
    'mentions-legales' => ['titre' => 'Mentions légales',       'scripts' => []],
    'rgpd'             => ['titre' => 'Données personnelles',   'scripts' => []],
];

$page = $chemin === '' ? 'devanture' : $chemin;
$fichierPage = __DIR__ . '/../templates/' . $page . '.php';

if (isset($pages[$page]) && is_file($fichierPage)) {
    $titre   = $pages[$page]['titre'];
    $scripts = $pages[$page]['scripts'];
    ob_start();
    require $fichierPage;
    $contenu = ob_get_clean();
} else {
    http_response_code(404);
    $page    = 'erreur';
    $titre   = 'Page introuvable';
    $scripts = [];
    $contenu = '<h1>Cette pièce n\'existe pas</h1><p><a href="/hall">Retour au hall</a></p>';
}

require __DIR__ . '/../templates/layout.php';