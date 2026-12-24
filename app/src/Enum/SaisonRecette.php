<?php

namespace App\Enum;

/**
 * Moment de l'année conseillé pour une recette.
 */
enum SaisonRecette: string
{
    case Hiver = 'hiver';
    case Printemps = 'printemps';
    case Ete = 'ete';
    case Automne = 'automne';
}
