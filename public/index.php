<?php
declare(strict_types=1);

// Serveur PHP intégré (en local) : laisse passer les vrais fichiers (CSS, JS, images, polices)
if (PHP_SAPI === 'cli-server') {
    $fichier = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($fichier)) {
        return false;
    }
}

$chemin = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '', '/');

// L'API (/api/...) et l'admin (/admin/...) seront branchés avec feature/api et feature/admin
if ($chemin === 'api' || str_starts_with($chemin, 'api/')) {
    http_response_code(404);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['erreur' => 'Route inconnue']);
    exit;
}

// Liste blanche des pages : seul ce qui est ici peut être affiché
$pages = [
    'devanture'        => ['titre' => 'Bienvenue',              'scripts' => []],
    'comptoir'         => ['titre' => 'Le comptoir',            'scripts' => ['comptoir.js']],
    'hall'             => ['titre' => 'Le hall',                'scripts' => ['vitrine.js']],
    'piece'            => ['titre' => 'Les bacs',               'scripts' => ['bacs.js', 'lecteur.js']],
    'musique'          => ['titre' => 'Fiche du disque',        'scripts' => ['lecteur.js', 'contribution.js']],
    'mon-bac'          => ['titre' => 'Mon bac',                'scripts' => []],
    'caisse'           => ['titre' => 'La caisse',              'scripts' => []],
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