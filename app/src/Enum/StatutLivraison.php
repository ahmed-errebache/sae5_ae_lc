<?php

namespace App\Enum;

/**
 * Où en est la livraison d'un panier.
 */
enum StatutLivraison: string
{
    case Prevue = 'prevue';
    case Livree = 'livree';

    /** La personne a prévenu qu'elle ne viendra pas */
    case Absent = 'absent';

    /** Remplacée par une autre livraison */
    case Reportee = 'reportee';

    case Annulee = 'annulee';
}
