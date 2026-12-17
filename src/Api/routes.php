<?php
declare(strict_types=1);

/**
 * Liste des routes de l'API (cahier technique, 6.5).
 * Chargé par public/index.php, qui fournit $router.
 *
 * @var App\Core\Router $router
 */

use App\Core\Auth;
use App\Core\Database;
use App\Core\ErreurApi;
use App\Core\Router;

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
// Routes de test provisoires (à retirer avant la PR)
// ---------------------------------------------------------------------

$router->get('/api/etat', function (): array {
    $pdo = Database::getInstance()->getConnexion();
    return ['etat' => 'ok', 'disques' => (int) $pdo->query('SELECT COUNT(*) FROM album')->fetchColumn()];
});

$router->get('/api/etat/{id}', function (array $p): array {
    $requete = Database::getInstance()->getConnexion()->prepare('SELECT titre FROM album WHERE id = :id');
    $requete->execute(['id' => (int) $p['id']]);
    $titre = $requete->fetchColumn();
    if ($titre === false) {
        throw new ErreurApi('Disque introuvable', 404);
    }
    return ['id' => (int) $p['id'], 'titre' => $titre];
});

$router->post('/api/etat', fn(): array => ['etat' => 'envoi accepté']);