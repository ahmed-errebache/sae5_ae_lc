<?php

namespace App\Enum;

/**
 * Ce qu'un règlement paie.
 */
enum ObjetReglement: string
{
    case Abonnement = 'abonnement';
    case Adhesion = 'adhesion';

    /** Correction d'un solde */
    case Regularisation = 'regularisation';
}
