<?php

namespace App\Enum;

/**
 * Qui peut choisir un point de dépôt (cahier des charges § 3.2).
 */
enum CategorieDepot: string
{
    /** Ouvert à tous */
    case Public = 'public';

    /** Réservé à certaines personnes, qui ont un code */
    case Reserve = 'reserve';

    /** Client professionnel : jamais affiché sur la carte publique */
    case Professionnel = 'professionnel';
}
