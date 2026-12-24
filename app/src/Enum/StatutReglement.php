<?php

namespace App\Enum;

/**
 * Où en est un règlement.
 */
enum StatutReglement: string
{
    /** Échéance à venir */
    case Prevu = 'prevu';

    case Encaisse = 'encaisse';

    /** Refusé par la banque */
    case Rejete = 'rejete';
}
