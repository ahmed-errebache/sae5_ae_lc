<?php

namespace App\Enum;

/**
 * Pourquoi le jardin ne livre pas.
 */
enum TypeFermeture: string
{
    /** Toute une semaine sans livraison */
    case SemaineNonLivrable = 'semaine_non_livrable';

    /** La livraison est décalée dans la même semaine */
    case JourFerie = 'jour_ferie';
}
