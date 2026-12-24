<?php

namespace App\Enum;

/**
 * Moyen de paiement.
 */
enum ModeReglement: string
{
    case Cheque = 'cheque';
    case Especes = 'especes';
    case CarteBancaire = 'carte_bancaire';

    /** Prélèvement SEPA */
    case Prelevement = 'prelevement';
}
