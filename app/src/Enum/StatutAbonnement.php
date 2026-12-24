<?php

namespace App\Enum;

/**
 * Où en est un abonnement.
 */
enum StatutAbonnement: string
{
    /** Commandé, pas encore confirmé par le jardin */
    case EnAttente = 'en_attente';

    case Actif = 'actif';

    /** Arrêté avant la fin */
    case Resilie = 'resilie';

    /** Arrivé à sa date de fin */
    case Termine = 'termine';
}
