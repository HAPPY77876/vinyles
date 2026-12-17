<?php
declare(strict_types=1);

/**
 * Liste des routes de l'API (cahier technique, 6.5).
 * Chargé par public/index.php, qui fournit $router.
 *
 * @var App\Core\Router $router
 */

use App\Api\CatalogueApi;
use App\Api\DecouverteApi;
use App\Api\VisiteApi;
use App\Core\Auth;
use App\Core\Router;

// ---------------------------------------------------------------------
// Catalogue (public)
// ---------------------------------------------------------------------

$router->get('/api/portes', [CatalogueApi::class, 'portes']);            // F03
$router->get('/api/portes/{slug}/bacs', [CatalogueApi::class, 'bacs']);  // F05
$router->get('/api/albums/{id}', [CatalogueApi::class, 'album']);        // F06

$router->get('/api/vitrine', [DecouverteApi::class, 'vitrine']);                 // F01
$router->get('/api/surprise', [DecouverteApi::class, 'surprise']);               // F04
$router->get('/api/recommandation', [DecouverteApi::class, 'recommandation']);   // F11
$router->get('/api/recherche', [DecouverteApi::class, 'recherche']);             // F14

// ---------------------------------------------------------------------
// Visite et caisse (public, anonyme)
// ---------------------------------------------------------------------

$router->post('/api/visites', [VisiteApi::class, 'demarrer']);                         // F02, RG18
$router->post('/api/visites/{jeton}/evenements', [VisiteApi::class, 'evenement']);    // RG18
$router->get('/api/visites/{jeton}/recap', [VisiteApi::class, 'recap']);              // F12

// ---------------------------------------------------------------------
// Compte (F13)
// ---------------------------------------------------------------------

$router->post('/api/inscription', function (): array {
    $d = Router::corps();
    return ['utilisateur' => Auth::inscrire($d['pseudo'] ?? '', $d['email'] ?? '', $d['mot_de_passe'] ?? '')];
});

$router->post('/api/connexion', function (): array {
    $d = Router::corps();
    return ['utilisateur' => Auth::connecter($d['email'] ?? '', $d['mot_de_passe'] ?? '')];
});

$router->post('/api/deconnexion', function (): array {
    Auth::deconnecter();
    return ['ok' => true];
});

// Qui est connecté ? (barre du haut) : null pour un visiteur
$router->get('/api/moi', function (): array {
    $utilisateur = Auth::utilisateur();
    return ['utilisateur' => $utilisateur !== null ? Auth::versPublic($utilisateur) : null];
});