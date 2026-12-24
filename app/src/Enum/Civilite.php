<?php

namespace App\Enum;

/**
 * Civilité d'une personne.
 */
enum Civilite: string
{
    case Madame = 'Mme';
    case Monsieur = 'M.';
}
