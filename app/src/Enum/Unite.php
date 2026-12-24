<?php

namespace App\Enum;

/**
 * Unité dans laquelle un produit est compté et vendu.
 */
enum Unite: string
{
    case Kilogramme = 'kg';
    case Piece = 'pièce';
    case Botte = 'botte';
    case Filet = 'filet';
    case Boite = 'boîte';
    case Bouteille = 'bouteille';
    case Colis = 'colis';
}
