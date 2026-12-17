<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Associe chaque adresse de l'API (/api/...) à une fonction.
 * Exemple :
 *   $router->get('/api/albums/{id}', fn(array $p) => ['id' => $p['id']]);
 * La fonction reçoit les morceaux variables de l'adresse ({id}, {slug}…)
 * et renvoie un tableau, que le Router envoie en JSON.
 */
final class Router
{
    /** @var array<int, array{methode: string, motif: string, action: callable}> */
    private array $routes = [];

    public function get(string $chemin, callable $action): void    { $this->ajouter('GET', $chemin, $action); }
    public function post(string $chemin, callable $action): void   { $this->ajouter('POST', $chemin, $action); }
    public function put(string $chemin, callable $action): void    { $this->ajouter('PUT', $chemin, $action); }
    public function patch(string $chemin, callable $action): void  { $this->ajouter('PATCH', $chemin, $action); }
    public function delete(string $chemin, callable $action): void { $this->ajouter('DELETE', $chemin, $action); }

    private function ajouter(string $methode, string $chemin, callable $action): void
    {
        // /api/albums/{id} devient le motif #^/api/albums/(?P<id>[^/]+)$#
        $motif = '#^' . preg_replace('#\{([a-z_]+)\}#', '(?P<$1>[^/]+)', $chemin) . '$#';
        $this->routes[] = ['methode' => $methode, 'motif' => $motif, 'action' => $action];
    }

    /** Cherche la route qui correspond à la requête et envoie la réponse JSON. */
    public function traiter(string $methode, string $uri): void
    {
        $chemin = rtrim((string) strtok($uri, '?'), '/');
        $adresseConnue = false;

        foreach ($this->routes as $route) {
            if (!preg_match($route['motif'], $chemin, $morceaux)) {
                continue;
            }
            $adresseConnue = true;
            if ($route['methode'] !== $methode) {
                continue;
            }

            // On ne garde que les morceaux nommés : ['id' => '21']
            $parametres = array_filter($morceaux, 'is_string', ARRAY_FILTER_USE_KEY);

            try {
                self::envoyer(($route['action'])($parametres) ?? ['ok' => true]);
            } catch (ErreurApi $erreur) {
                self::envoyer(['erreur' => $erreur->getMessage()], $erreur->getCode() ?: 400);
            } catch (\DomainException $erreur) {
                // Règle de gestion non respectée dans une classe métier (ex. note de 6) : 422
                self::envoyer(['erreur' => $erreur->getMessage()], 422);
            } catch (\Throwable $erreur) {
                // Le détail reste dans le journal du serveur, jamais envoyé au visiteur
                error_log((string) $erreur);
                self::envoyer(['erreur' => 'Erreur du serveur'], 500);
            }
            return;
        }

        // Adresse connue mais mauvaise méthode (ex. DELETE au lieu de GET) : 405, sinon 404
        $adresseConnue
            ? self::envoyer(['erreur' => 'Méthode non autorisée'], 405)
            : self::envoyer(['erreur' => 'Route inconnue'], 404);
    }

    /** Données envoyées par le navigateur : JSON (fetch) ou formulaire classique. */
    public static function corps(): array
    {
        $json = json_decode((string) file_get_contents('php://input'), true);
        return is_array($json) ? $json : $_POST;
    }

    /** Envoie un tableau en JSON avec le code HTTP voulu. */
    public static function envoyer(array $donnees, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}