<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Jeton anti-falsification (CSRF), cahier technique C7 et 6.6.
 * Le jeton est rangé dans la session et écrit dans la page (balise meta).
 * api.js le renvoie dans l'en-tête X-CSRF-Token de chaque POST, PUT, PATCH et DELETE.
 */
final class Csrf
{
    /** Renvoie le jeton de la session (le crée la première fois). */
    public static function jeton(): string
    {
        Session::demarrer();
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    /** Vrai si le jeton reçu est celui de la session. */
    public static function estValide(?string $jetonRecu): bool
    {
        Session::demarrer();
        return is_string($jetonRecu)
            && !empty($_SESSION['csrf'])
            && hash_equals($_SESSION['csrf'], $jetonRecu); // comparaison sans fuite de temps
    }

    /** Vérifie la requête en cours : les lectures (GET) passent, les écritures exigent le jeton. */
    public static function requeteAutorisee(): bool
    {
        $methode = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        if (in_array($methode, ['GET', 'HEAD', 'OPTIONS'], true)) {
            return true;
        }
        return self::estValide($_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf'] ?? null);
    }
}