<?php
declare(strict_types=1);

/**
 * Liste des routes de l'API (cahier technique, 6.5).
 * Chargé par public/index.php, qui fournit $router.
 *
 * @var App\Core\Router $router
 */

use App\Core\Database;
use App\Core\ErreurApi;

// Route de test provisoire : vérifie que l'API et la base répondent
$router->get('/api/etat', function (): array {
    $pdo = Database::getInstance()->getConnexion();
    return [
        'etat'    => 'ok',
        'disques' => (int) $pdo->query('SELECT COUNT(*) FROM album')->fetchColumn(),
    ];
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

// Test provisoire du jeton CSRF : un envoi (POST) n'est accepté qu'avec le jeton
$router->post('/api/etat', fn(): array => ['etat' => 'envoi accepté']);