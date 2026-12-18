<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Démarre la session PHP avec des réglages sûrs (cahier technique, 6.6) :
 * cookie HttpOnly, Secure en HTTPS, SameSite=Lax, fin après 2 h d'inactivité.
 */
final class Session
{
    private const INACTIVITE_MAX = 2 * 60 * 60; // 2 heures, en secondes

    public static function demarrer(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $https = ($_SERVER['HTTPS'] ?? '') === 'on';
        session_set_cookie_params([
            'lifetime' => 0,        // le cookie disparaît à la fermeture du navigateur
            'path'     => '/',
            'secure'   => $https,   // vrai sur alwaysdata (HTTPS), faux en local
            'httponly' => true,     // le JavaScript ne peut pas lire le cookie
            'samesite' => 'Lax',
        ]);
        session_start();

        // Déconnexion automatique après 2 h sans activité
        $derniere = $_SESSION['derniere_activite'] ?? null;
        if ($derniere !== null && time() - $derniere > self::INACTIVITE_MAX) {
            session_unset();
            session_regenerate_id(true);
        }
        $_SESSION['derniere_activite'] = time();
    }
}