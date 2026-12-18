<?php
declare(strict_types=1);

/**
 * Liste des routes de l'API (cahier technique, 6.5).
 * Chargé par public/index.php, qui fournit $router.
 *
 * @var App\Core\Router $router
 */

use App\Api\AdminApi;
use App\Api\CatalogueAdminApi;
use App\Api\CatalogueApi;
use App\Api\DecouverteApi;
use App\Api\MembreApi;
use App\Api\SpotifyApi;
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

// ---------------------------------------------------------------------
// Membres connectés (RG01 : 401 sinon)
// ---------------------------------------------------------------------

$router->get('/api/bac', [MembreApi::class, 'lireBac']);                     // F07
$router->post('/api/bac', [MembreApi::class, 'ajouterAuBac']);               // F07, RG10
$router->delete('/api/bac', [MembreApi::class, 'retirerDuBac']);             // F07
$router->post('/api/bac/fusion', [MembreApi::class, 'fusionnerBac']);        // RG10

$router->put('/api/albums/{id}/note', [MembreApi::class, 'noter']);          // F08, RG11
$router->post('/api/pistes/{id}/like', [MembreApi::class, 'liker']);         // F09, RG20

$router->post('/api/contributions', [MembreApi::class, 'contribuer']);       // F10, RG12, RG14
$router->get('/api/moi/contributions', [MembreApi::class, 'mesContributions']); // F13, RG13

$router->put('/api/moi/preferences', [MembreApi::class, 'preferences']);     // F02
$router->delete('/api/moi', [MembreApi::class, 'supprimerCompte']);          // CF5

// ---------------------------------------------------------------------
// Option Spotify (B08) : visiteurs, avec ou sans compte Vinyland
// ---------------------------------------------------------------------

$router->get('/api/spotify', [SpotifyApi::class, 'etat']);
$router->post('/api/spotify/playlist', [SpotifyApi::class, 'ajouterPlaylist']);
$router->post('/api/spotify/deconnexion', [SpotifyApi::class, 'deconnexion']);

// ---------------------------------------------------------------------
// Back-office (RG17 : chaque route vérifie le rôle admin)
// ---------------------------------------------------------------------

$router->get('/api/admin/stats', [AdminApi::class, 'stats']);                          // A2
$router->get('/api/admin/contributions', [AdminApi::class, 'contributions']);          // A4
$router->patch('/api/admin/contributions/{id}', [AdminApi::class, 'moderer']);         // A4, RG13
$router->get('/api/admin/visites', [AdminApi::class, 'visites']);                      // A5
$router->get('/api/admin/visites/{id}', [AdminApi::class, 'visite']);                 // A5

$router->patch('/api/admin/albums/{id}/publication', [CatalogueAdminApi::class, 'publication']); // A3, RG15

// A3 : les mêmes 5 routes pour les portes, les artistes, les albums et les pistes
foreach (['portes', 'artistes', 'albums', 'pistes'] as $ressource) {
    $router->get("/api/admin/$ressource", fn() => CatalogueAdminApi::lister($ressource));
    $router->get("/api/admin/$ressource/{id}", fn(array $p) => CatalogueAdminApi::voir($ressource, $p));
    $router->post("/api/admin/$ressource", fn() => CatalogueAdminApi::ajouter($ressource));
    $router->put("/api/admin/$ressource/{id}", fn(array $p) => CatalogueAdminApi::modifier($ressource, $p));
    $router->delete("/api/admin/$ressource/{id}", fn(array $p) => CatalogueAdminApi::supprimer($ressource, $p));
}