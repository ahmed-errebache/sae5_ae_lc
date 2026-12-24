<?php

namespace App\Enum;

/**
 * Rythme des livraisons d'un abonnement.
 */
enum Frequence: string
{
    /** Chaque semaine */
    case Hebdomadaire = 'hebdo';

    /** Toutes les 2 semaines */
    case Quinzaine = 'bimensuel';

    /** Chaque mois */
    case Mensuelle = 'mensuel';
}
