<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Erreur prévue de l'API (donnée invalide, accès refusé…).
 * Le Router la transforme en réponse JSON avec le bon code HTTP.
 * Exemple : throw new ErreurApi('Album introuvable', 404);
 */
final class ErreurApi extends \RuntimeException
{
}