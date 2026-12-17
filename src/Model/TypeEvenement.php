<?php
declare(strict_types=1);

namespace App\Model;

/**
 * Les deux types d'événement d'une visite (RG18), comme l'ENUM de la table evenement.
 */
enum TypeEvenement: string
{
    case ENTREE_PIECE = 'entree_piece';
    case ECOUTE       = 'ecoute';
}